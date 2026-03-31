<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Yajra\Datatables\Datatables;
use App\Models\Persona;
use App\Http\Requests\PersonaRequest;
use App\Models\Carrera;
use App\Models\Coordinador;
use App\Models\RelacionCarrera;
use App\Models\Rol;
use App\Models\UnidadAcademica;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;




class PersonaController extends Controller
{
    //
    public function index()
    {
        $userRol = Auth::user()->Rol;
        $userid = Auth::user()->id;
        $userUnidadAcademica = Auth::user()->UnidadAcademica;

        $item = Persona::from('Persona as Persona')
            ->leftJoin('UnidadAcademica as ua', 'Persona.UnidadAcademica', '=', 'ua.id')
            ->leftJoin('Rol as r', 'Persona.Rol', '=', 'r.id')
            ->leftJoin('Carrera as ca', 'Persona.Carrera', '=', 'ca.id')
            ->whereNull('Persona.deleted_at')
            ->where('Persona.id', '!=', $userid)
            ->where('r.id', '>=', $userRol);

        if ($userUnidadAcademica != 1) {
            $item = $item->where('Persona.UnidadAcademica', $userUnidadAcademica);
        }

        $item = $item->select('Persona.id', 'ua.Alias', 'r.Rol', 'ca.Carrera', 'Persona.ApellidoPaterno', 'Persona.ApellidoMaterno', 'Persona.Nombres', 'Persona.Persona', 'Persona.email');

        return Datatables::of($item)
            ->addIndexColumn()
            ->addColumn('action', function ($p) {
                return '<a class="btn btn-info btn-xs btn-datatable-Persona" id="' . $p->id .  '" style="color: white;"><i class="fa fa-bars"></i> ' . 'Detalles' . '</a> &nbsp;';
            })
            ->editColumn('id', '{{$id}}')
            ->make(true);
    }
    public function list()
    {
        $roles = Rol::select('id', 'Rol')->whereNull('deleted_at')->where('id', '>', Auth::user()->Rol)->get();
        $unidadesacademicas = UnidadAcademica::select('id', 'Alias')->whereNull('deleted_at')->where('id', '>', 1)->get();
        $carreras = Carrera::select('id', 'Carrera')->where('id', '>', 1)->whereNull('deleted_at')->get();

        $data = array(
            'success' => true,
            'roles' => $roles,
            'unidadesacademicas' => $unidadesacademicas,
            'carreras' => $carreras,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }

    public function show(Request $request)
    {
        $item = Persona::where('id', $request->id)->with('unidadacademica', 'rol')->first();
        $roles = Rol::select('id', 'Rol')->whereNull('deleted_at')->where('id', '>', 1)->get();
        $unidadesacademicas = UnidadAcademica::select('id', 'Alias')->whereNull('deleted_at')->where('id', '>', 1)->get();
        $carreras = Carrera::select('id', 'Carrera')->where('id', '>', 1)->whereNull('deleted_at')->get();

        if ($item->Rol == 2) {
            $item->Grado = Coordinador::where('id', $item->Coordinador)->value('Grado');
        }

        // Obtener las carreras relacionadas con la persona
        if ($item->Rol == 3) {
            $selectedCarreras = RelacionCarrera::where('persona_id', $item->id)->pluck('carrera_id')->toArray();
        } else {
            $selectedCarreras = [];
        }

        // Agregar selectedCarreras al objeto $item
        $item->selectedCarreras = $selectedCarreras;

        $data = array(
            'success' => true,
            'data' => $item,
            'roles' => $roles,
            'unidadesacademicas' => $unidadesacademicas,
            'carreras' => $carreras,
            'msg' => trans('messages.listed')
        );

        return response()->json($data);
    }


    public function store(PersonaRequest $request)
    {

        if ($request->id) {
            $item = Persona::findOrFail($request->id);
            if ($request->Rol == 2 && $item->Coordinador) {
                $Coor = Coordinador::findOrFail($item->Coordinador);
            }
            $msg = trans('messages.updated');
        } else {
            $item = new Persona();
            $item->CreatorIP = $request->ip();
            $item->CreatorUserName = Auth::user()->email;
            $item->CreatorFullUserName = Auth::user()->Usuario;
            if ($request->Rol == 2) {
                $Coor = new Coordinador();
                $item->CreatorIP = $request->ip();
                $Coor->CreatorUserName = Auth::user()->email;
                $Coor->CreatorFullUserName = Auth::user()->Usuario;
            }
            $msg = trans('messages.added');
        }


        if ($request->Rol == 2) {
            $Coor->Coordinador = $request->Grado . " " . $request->Nombres . " " . $request->ApellidoPaterno . " " . $request->ApellidoMaterno;
            $Coor->UnidadAcademica = $request->unidadacademica;
            $Coor->Grado = $request->Grado;
            $Coor->UpdaterIP = $request->ip();
            $Coor->UpdaterUserName = Auth::user()->email;
            $Coor->UpdaterFullUserName = Auth::user()->Usuario;
            $Coor->save();

            // Asigna el ID del Coordinador recién creado al item
            $item->Coordinador = $Coor->id;
        }

        $item->ApellidoPaterno = strtoupper($request->ApellidoPaterno);
        $item->ApellidoMaterno = strtoupper($request->ApellidoMaterno);
        $item->Nombres = strtoupper($request->Nombres);
        $item->Persona = strtoupper($request->Nombres) . " " . strtoupper($request->ApellidoPaterno) . " " . strtoupper($request->ApellidoMaterno);
        $item->UnidadAcademica = $request->unidadacademica;
        $item->Carrera = $request->Carrera ?? 1;
        $item->Rol = $request->Rol;
        $item->email = $request->email;
        $item->Activo = true;
        $item->Foto = $request->Foto;

        if ($request->password) {
            $item->password = bcrypt($request->password);
        }

        $item->UpdaterIP = $request->ip();
        $item->UpdaterUserName = Auth::user()->email;
        $item->UpdaterFullUserName = Auth::user()->Usuario;
        $item->save();

        if ($request->Rol == 3) {
            // Elimina las relaciones de carrera existentes
            RelacionCarrera::where('persona_id', $item->id)->delete();

            // Verifica si se han seleccionado carreras
            if ($request->has('selectedCarreras')) {
                foreach ($request->selectedCarreras as $carreraId) {
                    $relacionCarrera = new RelacionCarrera();
                    $relacionCarrera->persona_id = $item->id;
                    $relacionCarrera->carrera_id = $carreraId;
                    $relacionCarrera->save();
                }
            }
        }
        $result = array(
            'success' => true,
            'data' => $item,
            'msg' => $msg
        );
        return response()->json($result);
    }

    public function destroy(Request $request)
    {
        $persona = Persona::findOrFail($request->id);
        $persona->deleted_at = Carbon::now();
        $persona->DeleterUserName = Auth::user()->Persona;
        $persona->DeleterFullUserName = Auth::user()->Persona;
        $persona->DeleterIP =  $request->ip();
        $persona->email = $persona->email . '#' . Str::random(5);
        $persona->Activo = false;
        $persona->save();
        $msg = trans('messages.deleted');
        $result = array(
            'success' => true,
            'data' => null,
            'msg' => $msg
        );
        return response()->json($result);
    }

    public function select2(Request $request)
    {
        $term = trim($request->q);

        if (empty($term)) {
            return response()->json([]);
        }

        $items = Persona::where('Persona', 'like', '%' . $term . '%')
            ->limit(50);

        if (Auth::user()->Rol != 1)
            $items = $items->where('UnidadAcademica', Auth::user()->UnidadAcademica);

        $items = $items->get();

        $formatted_items = [];

        foreach ($items as $item) {
            $formatted_items[] = ['id' => $item->id, 'text' => $item->Persona];
        }
        return response()->json($formatted_items);
    }

    public function changePassword(Request $request)
    {
        $rules = array(
            'new' => 'required|required_with:confirm|same:confirm',
        );
        $this->validate($request, $rules);

        $persona = Persona::find($request->Persona);
        $persona->password = bcrypt($request->confirm);
        $persona->UpdaterIP = $request->ip();
        $persona->UpdaterUserName = Auth::user()->email;
        $persona->UpdaterFullUserName = Auth::user()->Usuario;
        $persona->save();

        $data = array(
            'success' => true,
            'data' => null,
            'msg' => 'Contraseña actualizada correctamente'
        );

        return response()->json($data);
    }
}
