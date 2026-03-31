<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use App\Models\Usuario;
use App\Http\Requests\UsuarioRequest;
use App\Models\UnidadOrganizativa;
use App\Models\Rol;
use Illuminate\Support\Str;
use App\Models\Catalogo;
use App\Models\UsuarioRol;


class UsuarioController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Nombres de tabla reales (evita hardcode "usuario", "tb_usuarios"...)
        $usuarioTable = (new Usuario)->getTable();              // ej: "usuario"
        $unidadTable  = (new UnidadOrganizativa)->getTable();   // ej: "unidad_organizativa"
        $cataTable    = (new Catalogo)->getTable();             // ej: "catalogo"

        // Base query con relaciones (para columnas derivadas y filtros)
        $query = Usuario::with(['unidadOrganizativa', 'catalogo', 'roles'])
            ->whereNull("{$usuarioTable}.deleted_at")
            ->where("{$usuarioTable}.id_usuario", '!=', $user->id_usuario); // no listarse a sí mismo

        // Roles del usuario logueado
        $isAdmin       = $user->roles->contains('id_rol', 1); // Administrador
        $isResponsable = $user->roles->contains('id_rol', 2); // Responsable
        $isVerifier    = $user->roles->contains('id_rol', 3); // Verificador

        /* -------------------------------------------------------------
           REGLAS DE VISIBILIDAD
           -------------------------------------------------------------
           Verificador ve TODO (sin filtro).
           Admin o Responsable ven solo su propia unidad.
           ---------------------------------------------------------- */
        if (!$isVerifier && ($isAdmin || $isResponsable)) {
            $query->where("{$usuarioTable}.id_unidad", $user->id_unidad);
        }

        /* -------------------------------------------------------------
           CAMPOS ENVIADOS AL DATATABLE
           ---------------------------------------------------------- */
        $data = $query->select([
            "{$usuarioTable}.id_usuario",
            "{$usuarioTable}.Usuario",
            "{$usuarioTable}.Email",
            "{$usuarioTable}.id_unidad",
            "{$usuarioTable}.id_catalogo",  // importante: necesitamos esto para la col 'catalogo'
            "{$usuarioTable}.Estado",
            "{$usuarioTable}.Nombre",
            "{$usuarioTable}.ApellidoPaterno",
            "{$usuarioTable}.ApellidoMaterno",
        ]);

        /* -------------------------------------------------------------
           RESPUESTA DATATABLES
           ---------------------------------------------------------- */
        return DataTables::of($data)
            ->addIndexColumn() // DT_RowIndex

            /* ------------------------------------------
               UNIDAD ASOCIADA (catálogo)
               ---------------------------------------- */
            ->addColumn('catalogo', function ($u) {
                // Podrías usar Nombre + Código si prefieres
                $c = $u->catalogo;
                return $c ? $c->Nombre : 'No tiene';
            })
            ->filterColumn('catalogo', function ($q, $keyword) {
                $q->whereHas('catalogo', function ($qq) use ($keyword) {
                    $qq->where('Nombre', 'like', "%{$keyword}%")
                        ->orWhere('Codigo', 'like', "%{$keyword}%");
                });
            })
            ->orderColumn('catalogo', function ($q, $order) use ($cataTable, $usuarioTable) {
                // Subconsulta: ordena por Nombre de catalogo
                $q->orderBy(
                    Catalogo::select('Nombre')
                        ->whereColumn("{$cataTable}.id_catalogo", "{$usuarioTable}.id_catalogo"),
                    $order
                );
            })

            /* ------------------------------------------
               (Opcional) UNIDAD ORGANIZATIVA por si algún front la usa
               ---------------------------------------- */
            ->addColumn('unidad', function ($u) {
                return optional($u->unidadOrganizativa)->Nombre ?? 'No tiene';
            })
            ->filterColumn('unidad', function ($q, $keyword) {
                $q->whereHas('unidadOrganizativa', function ($qq) use ($keyword) {
                    $qq->where('Nombre', 'like', "%{$keyword}%");
                });
            })
            ->orderColumn('unidad', function ($q, $order) use ($unidadTable, $usuarioTable) {
                $q->orderBy(
                    UnidadOrganizativa::select('Nombre')
                        ->whereColumn("{$unidadTable}.id_unidad", "{$usuarioTable}.id_unidad"),
                    $order
                );
            })

            /* ------------------------------------------
               ROLES (lista de nombres) – útil para otros usos
               ---------------------------------------- */
            ->addColumn('roles', function ($u) {
                return $u->roles->pluck('Nombre')->implode(', ');
            })

            /* ------------------------------------------
               ACCIONES
               ---------------------------------------- */
            ->addColumn('action', function ($u) {
                // Botón Detalles → clase usada por Vue (bindActionButtons)
                return '<button type="button" class="btn btn-info btn-xs btn-datatable-Usuario" '
                    . 'data-id="' . $u->id_usuario . '">'
                    . '<i class="fa fa-eye"></i> Detalles'
                    . '</button>';
            })

            ->rawColumns(['action'])
            ->make(true);
    }

    /* -------- list() -------- */
    public function list()
    {
        $user = Auth::user();
        $isAdmin       = $user->roles->contains('id_rol', 1);
        $isResponsable = $user->roles->contains('id_rol', 2);
        $isVerifier    = $user->roles->contains('id_rol', 3);

        // ✅ Permitir al Verificador ver y asignar rol 1 y 3
        if ($isVerifier) {
            $roles = Rol::select('id_rol', 'Nombre')->whereIn('id_rol', [1, 2, 3])->get();
        } else {
            // Admin y Responsable ven solo 1 y 2
            $roles = Rol::select('id_rol', 'Nombre')->whereIn('id_rol', [3, 2, 1])->get();
        }

        // Unidades y catálogos según rol
        if ($isVerifier) {
            $unidades  = UnidadOrganizativa::select('id_unidad', 'Nombre')->get();
            $catalogos = \App\Models\Catalogo::select('id_catalogo', 'Nombre', 'Codigo', 'id_unidad')->get();
        } else {
            $unidades  = UnidadOrganizativa::where('id_unidad', $user->id_unidad)->get();
            $catalogos = \App\Models\Catalogo::where('id_unidad', $user->id_unidad)->get();
        }

        return response()->json([
            'success' => true,
            'roles' => $roles,
            'unidades' => $unidades,
            'catalogos' => $catalogos,
            'msg' => trans('messages.listed')
        ]);
    }


    /* -------- show() -------- */
    public function show(Request $request)
    {
        $user = Auth::user();
        $isVerifier = $user->roles->contains('id_rol', 3);

        $u = Usuario::with('roles', 'unidadOrganizativa')->findOrFail($request->id);

        // ✅ Mostrar roles adecuados según quién visualiza
        if ($isVerifier) {
            $roles = Rol::select('id_rol', 'Nombre')->whereIn('id_rol', [1, 3])->get();
        } else {
            $roles = Rol::select('id_rol', 'Nombre')->whereIn('id_rol', [1, 2])->get();
        }

        $catalogos = \App\Models\Catalogo::where('id_unidad', $u->id_unidad)->get();
        $unidades  = UnidadOrganizativa::select('id_unidad', 'Nombre')->where('id_unidad', $u->id_unidad)->get();

        return response()->json([
            'success' => true,
            'data' => $u,
            'selectedRoles' => $u->roles->pluck('id_rol'),
            'roles' => $roles,
            'unidades' => $unidades,
            'catalogos' => $catalogos,
            'msg' => trans('messages.listed')
        ]);
    }
    /* -------- store() -------- */
    public function store(UsuarioRequest $r)
    {
        // IDs de rol (ajusta si difieren en tu BD)
        $ROL_ADMIN       = 1;
        $ROL_RESPONSABLE = 2;
        $ROL_VERIFICADOR = 3;

        $auth = Auth::user();

        $isVerifier    = $auth->roles->contains('id_rol', $ROL_VERIFICADOR);
        $isResponsable = $auth->roles->contains('id_rol', $ROL_RESPONSABLE);
        $isAdmin       = $auth->roles->contains('id_rol', $ROL_ADMIN);

        /* -------------------------------------------------
       Crear vs Actualizar
       ------------------------------------------------- */
        if ($r->id_usuario) {
            // UPDATE
            $u   = Usuario::findOrFail($r->id_usuario);
            $msg = trans('messages.updated');
        } else {
            // CREATE
            $u   = new Usuario();
            $u->CreatorIP           = $r->ip();
            $u->CreatorUserName     = $auth->Usuario;
            $u->CreatorFullUserName = $auth->Nombre;
            $msg = trans('messages.added');
        }

        /* -------------------------------------------------
       Determinar rol a asignar (sólo creación)
       ------------------------------------------------- */
        $roleToAssign = null;

        if (!$r->id_usuario) {
            if ($isVerifier) {
                // Verificador puede crear Responsable o Verificador (radio)
                $selected = (int) $r->input('selectedRole'); // del form
                if (in_array($selected, [$ROL_RESPONSABLE, $ROL_VERIFICADOR], true)) {
                    $roleToAssign = $selected;
                } else {
                    // fallback: Responsable
                    $roleToAssign = $ROL_RESPONSABLE;
                }
            } elseif ($isResponsable) {
                // Responsable siempre crea Administrador
                $roleToAssign = $ROL_ADMIN;
            } elseif ($isAdmin) {
                // Define política si un Admin crea usuarios:
                // $roleToAssign = $ROL_VERIFICADOR;  // ejemplo
                $roleToAssign = null;
            }
        }

        /* -------------------------------------------------
       Unidad / Catálogo según rol a asignar
       -------------------------------------------------
       - Si Verificador crea Verificador -> SIN unidad / catálogo.
       - Si Verificador crea Responsable -> usa id_unidad / id_catalogo del form.
       - Si Responsable crea Admin       -> fuerza unidad del creador.
       - Si Admin crea (no definido)     -> fuerza su unidad (puedes cambiar).
       - En UPDATE: NO cambiar unidad (pero aplico misma regla de seguridad).
    ------------------------------------------------- */
        if ($isVerifier) {
            if ($roleToAssign === $ROL_VERIFICADOR) {
                // sin unidad
                $u->id_unidad   = null;
                $u->id_catalogo = null;
            } else {
                // creando Responsable: necesita unidad (viene del request)
                $u->id_unidad   = $r->input('id_unidad');
                $u->id_catalogo = $r->input('id_catalogo');
            }
        } elseif ($isResponsable) {
            // fuerza la unidad del creador
            $u->id_unidad   = $auth->id_unidad;
            $u->id_catalogo = $r->input('id_catalogo'); // si aplica
        } else { // Admin u otros
            $u->id_unidad   = $auth->id_unidad;
            $u->id_catalogo = $r->input('id_catalogo');
        }

        /* -------------------------------------------------
       Datos básicos
       ------------------------------------------------- */
        $u->fill($r->only([
            'Nombre',
            'ApellidoPaterno',
            'ApellidoMaterno',
            'Usuario',
            'Email',
            'Estado',
        ]));

        if ($r->filled('password')) {
            $u->Password = bcrypt($r->input('password'));
        }

        $u->UpdaterIP           = $r->ip();
        $u->UpdaterUserName     = $auth->Usuario;
        $u->UpdaterFullUserName = $auth->Nombre;
        $u->save();

        /* -------------------------------------------------
       Sincronizar rol (solo creación)
       ------------------------------------------------- */
        if (!$r->id_usuario && !is_null($roleToAssign)) {
            $u->roles()->sync([$roleToAssign]);
        }
        // update: no tocar roles

        return response()->json([
            'success' => true,
            'data'    => $u->load('roles'),
            'msg'     => $msg,
        ]);
    }

    public function destroy(Request $r)
    {
        $u = Usuario::findOrFail($r->id);
        $u->deleted_at = Carbon::now();
        $u->DeleterUserName = Auth::user()->Usuario;
        $u->DeleterFullUserName = Auth::user()->Nombre;
        $u->DeleterIP = $r->ip();
        $u->Estado = false;
        $u->Usuario = $u->Usuario . '#' . Str::random(5);
        $u->save();

        return response()->json([
            'success' => true,
            'data' => null,
            'msg' => trans('messages.deleted')
        ]);
    }

    public function changePassword(Request $r)
    {
        $r->validate([
            'id_usuario' => 'required|integer',
            'new' => 'required|min:6|same:confirm'
        ]);
        $u = Usuario::findOrFail($r->id_usuario);
        $u->Password = bcrypt($r->new);
        $u->UpdaterIP = $r->ip();
        $u->UpdaterUserName = Auth::user()->Usuario;
        $u->UpdaterFullUserName = Auth::user()->Nombre;
        $u->save();

        return response()->json([
            'success' => true,
            'data' => null,
            'msg' => 'Contraseña actualizada'
        ]);
    }
    // En UsuarioController.php o controlador adecuado

    public function actualizarCatalogo(Request $request)
    {
        /** @var \App\Models\Usuario $user */
        $user = auth()->user();

        $request->validate([
            'id_catalogo' => 'required|integer|exists:catalogo,id_catalogo',
        ]);

        $user->id_catalogo = $request->id_catalogo;
        $user->save();

        return response()->json(['message' => 'Catálogo actualizado correctamente']);
    }

    public function agregarRol(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'id_rol' => 'required|integer|exists:rol,id_rol',
        ]);

        // Verificar si ya tiene ese rol (evitar duplicados)
        $yaTieneRol = UsuarioRol::where('id_usuario', $user->id_usuario)
            ->where('id_rol', $request->id_rol)
            ->exists();

        if ($yaTieneRol) {
            return response()->json([
                'message' => 'Rol ya estaba asignado previamente. No se volvió a crear.'
            ]);
        }

        // Verificar cantidad de roles actuales (máximo 2)
        $cantidadRoles = UsuarioRol::where('id_usuario', $user->id_usuario)->count();

        if ($cantidadRoles >= 2) {
            return response()->json([
                'message' => 'El usuario ya tiene dos roles. No se agregó un tercero.'
            ]);
        }

        // Crear nuevo rol
        UsuarioRol::create([
            'id_usuario'          => $user->id_usuario,
            'id_rol'              => $request->id_rol,
            'CreatorUserName'     => $user->Usuario,
            'CreatorFullUserName' => $user->Nombre,
            'CreatorIP'           => $request->ip(),
        ]);

        return response()->json(['message' => 'Rol asignado correctamente']);
    }
    public function cambiarRolActivo(Request $request)
    {
        // Forzar usuario ID = 5 para el experimento
        $user = \App\Models\Usuario::findOrFail(5);

        $request->validate([
            'id_rol' => 'required|integer|exists:rol,id_rol',
        ]);

        $nuevoRolId = $request->input('id_rol');

        // ¿El usuario realmente tiene ese rol asignado?
        $pivot = \App\Models\UsuarioRol::where('id_usuario', $user->id_usuario)
            ->where('id_rol', $nuevoRolId)
            ->first();

        if (!$pivot) {
            return response()->json(['error' => 'No tiene asignado ese rol.'], 403);
        }

        // SOLO afectar al usuario con id_usuario = 5
        \App\Models\UsuarioRol::where('id_usuario', 5)->update(['estado' => false]);
        $pivot->estado = true;
        $pivot->save();

        $user->load('roles');

        $roles = $user->roles->map(function ($rol) {
            return [
                'id_rol' => $rol->id_rol,
                'Nombre' => $rol->Nombre,
                'activo' => $rol->pivot->estado == true,
            ];
        });

        return response()->json([
            'success'    => true,
            'rol_activo' => $nuevoRolId,
            'roles'      => $roles,
            'msg'        => 'Rol activo actualizado correctamente (usuario id=5)',
        ]);
    }
}
