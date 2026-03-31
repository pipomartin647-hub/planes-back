<?php

use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\CarreraController;
use App\Http\Controllers\CreateConvController;
use App\Http\Controllers\CreateDiagController;
use App\Http\Controllers\CreateIDiagController;
use App\Http\Controllers\CreateInstController;
use App\Http\Controllers\CreateProgController;
use App\Http\Controllers\CreateSupleController;
use App\Http\Controllers\EvaluadorController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\IdiomaController;
use App\Http\Controllers\InstitucionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\RolController;
use App\Http\Controllers\UnidadAcademicaController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\TipoReporteController;

//Planes
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\UnidadOrganizativaController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\JsonPlanController;
use App\Http\Controllers\PlanReporteController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('uploadFile', function (Request $request) {
    try {
        if ($request->hasFile('File')) {
            $fileName = md5(uniqid() . \Carbon\Carbon::now()) . '.' . strtolower($request->file('File')->getClientOriginalExtension());
            //dd($request->op);
            $path = $request->file('File')->storeAs('documents', $fileName, 'public');

            $data = array(
                'success' => true,
                'data' => $fileName,
                'msg' => trans('messages.file_uplodaded')
            );
        } else {
            $data = array(
                'success' => false,
                'data' => null,
                'msg' => 'Error al guardar archivo.'
            );
        }
    } catch (\Exception $e) {
        $data = array(
            'success' => false,
            'data' => null,
            'msg' => $e->getMessage()
        );
    }
    return response()->json($data);
})->name('utils.uploadFile');

Route::post('login', [LoginController::class, 'login'])->middleware('guest');
Route::post('loginToken365', [LoginController::class, 'loginToken365'])->middleware('guest');

/************************************ USUARIO *********************/
Route::group(['prefix' => 'Usuario', 'middleware' => 'auth:api'], function () {
    Route::get('/list',              [UsuarioController::class, 'list'])->name('Usuario.list');
    Route::get('/index',             [UsuarioController::class, 'index'])->name('Usuario.index');
    Route::post('/store',            [UsuarioController::class, 'store'])->name('Usuario.store');
    Route::post('/destroy',          [UsuarioController::class, 'destroy'])->name('Usuario.destroy');
    Route::get('/show',              [UsuarioController::class, 'show'])->name('Usuario.show');
    Route::post('/changePassword',   [UsuarioController::class, 'changePassword'])->name('Usuario.changePassword');

    Route::post('/actualizarCatalogo', [UsuarioController::class, 'actualizarCatalogo'])->name('Usuario.actualizarCatalogo');
    Route::post('/agregarRol', [UsuarioController::class, 'agregarRol'])->name('Usuario.agregarRol');

    // <<--- NUEVA RUTA PARA CAMBIO DE ROL ACTIVO
    Route::post('/cambiarRolActivo', [UsuarioController::class, 'cambiarRolActivo'])->name('Usuario.cambiarRolActivo');
});


/************************************ UNIDAD ORGANIZATIVA *********************/

Route::group(['prefix' => 'UnidadOrganizativa', 'middleware' => 'auth:api'], function () {
    Route::get('/index',   [UnidadOrganizativaController::class, 'index'])->name('UnidadOrganizativa.index');
    Route::get('/list',    [UnidadOrganizativaController::class, 'list'])->name('UnidadOrganizativa.list');
    Route::get('/show',    [UnidadOrganizativaController::class, 'show'])->name('UnidadOrganizativa.show');
    Route::post('/store',  [UnidadOrganizativaController::class, 'store'])->name('UnidadOrganizativa.store');
    Route::post('/destroy', [UnidadOrganizativaController::class, 'destroy'])->name('UnidadOrganizativa.destroy');
});
/************************************ CATALOGO *********************/

Route::group(['prefix' => 'Catalogo', 'middleware' => 'auth:api'], function () {
    Route::get('/index',    [CatalogoController::class, 'index'])->name('Catalogo.index');
    Route::get('/list',     [CatalogoController::class, 'list'])->name('Catalogo.list');
    Route::get('/show',     [CatalogoController::class, 'show'])->name('Catalogo.show');
    Route::post('/store',   [CatalogoController::class, 'store'])->name('Catalogo.store');
    Route::post('/destroy', [CatalogoController::class, 'destroy'])->name('Catalogo.destroy');
    Route::get('/por-unidad', [CatalogoController::class, 'porUnidad']);
});

/************************************ PLAN *********************/
Route::group(['prefix' => 'Plan', 'middleware' => 'auth:api'], function () {
    Route::get('/index',    [PlanController::class, 'index'])->name('Plan.index');
    Route::get('/index2',   [PlanController::class, 'index2'])->name('Plan.index2');
    Route::get('/list',     [PlanController::class, 'list'])->name('Plan.list');
    Route::get('/show',     [PlanController::class, 'show'])->name('Plan.show');
    Route::post('/store',   [PlanController::class, 'store'])->name('Plan.store');
    Route::post('/destroy', [PlanController::class, 'destroy'])->name('Plan.destroy');
    Route::get('/fase',     [PlanController::class, 'detallePorFase']);

    Route::post('/aprobar',  [PlanController::class, 'aprobar']);
    Route::post('/corregir', [PlanController::class, 'corregir']);

    Route::get('/aprobados/{id}', [PlanController::class, 'listarPlanesAprobados']);
    Route::get('/resumen/admin',  [PlanController::class, 'listarResumenPlanesAdmin'])->name('Plan.resumen.admin');

    Route::post('/mandar-observaciones', [PlanController::class, 'mandarObservaciones']); // ✅ NUEVO
    Route::get('/observables', [PlanController::class, 'listarPlanesObservables'])->name('Plan.planes.observables');
});




/****************************************** ROL *********************************/
Route::group(['prefix' => 'Rol', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [RolController::class, 'list'])->name('Rol.list');
    Route::get('/index', [RolController::class, 'index'])->name('Rol.index');
    Route::post('/destroy', [RolController::class, 'destroy'])->name('Rol.destroy');
    Route::post('/store', [RolController::class, 'store'])->name('Rol.store');
    Route::get('/show', [RolController::class, 'show'])->name('Rol.show');
});

/************************************ UNIDAD ACADEMICA *****************/
Route::group(['prefix' => 'UnidadAcademica', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [UnidadAcademicaController::class, 'list'])->name('UnidadAcademica.list');
    Route::get('/index', [UnidadAcademicaController::class, 'index'])->name('UnidadAcademica.index');
    Route::post('/destroy', [UnidadAcademicaController::class, 'destroy'])->name('UnidadAcademica.destroy');
    Route::post('/store', [UnidadAcademicaController::class, 'store'])->name('UnidadAcademica.store');
    Route::get('/show', [UnidadAcademicaController::class, 'show'])->name('UnidadAcademica.show');
});

/************************************ PERSONA *****************/
Route::group(['prefix' => 'Persona', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [PersonaController::class, 'list'])->name('Persona.list');
    Route::get('/index', [PersonaController::class, 'index'])->name('Persona.index');
    Route::post('/destroy', [PersonaController::class, 'destroy'])->name('Persona.destroy');
    Route::post('/store', [PersonaController::class, 'store'])->name('Persona.store');
    Route::get('/show', [PersonaController::class, 'show'])->name('Persona.show');
    Route::get('/select2', [PersonaController::class, 'select2'])->name('Persona.select2');
    Route::post('/changePassword', [PersonaController::class, 'changePassword'])->name('Persona.changePassword');
});

/************************************ CARRERA *****************/
Route::group(['prefix' => 'Carrera', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [CarreraController::class, 'list'])->name('Carrera.list');
    Route::get('/index', [CarreraController::class, 'index'])->name('Carrera.index');
    Route::post('/destroy', [CarreraController::class, 'destroy'])->name('Carrera.destroy');
    Route::post('/store', [CarreraController::class, 'store'])->name('Carrera.store');
    Route::get('/show', [CarreraController::class, 'show'])->name('Carrera.show');
});

/************************************ EVALUADOR *****************/
Route::group(['prefix' => 'Evaluador', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [EvaluadorController::class, 'list'])->name('Evaluador.list');
    Route::get('/index', [EvaluadorController::class, 'index'])->name('Evaluador.index');
    Route::post('/destroy', [EvaluadorController::class, 'destroy'])->name('Evaluador.destroy');
    Route::post('/store', [EvaluadorController::class, 'store'])->name('Evaluador.store');
    Route::get('/show', [EvaluadorController::class, 'show'])->name('Evaluador.show');
});

/************************************ INSTITUCION *****************/
Route::group(['prefix' => 'Institucion', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [InstitucionController::class, 'list'])->name('Institucion.list');
    Route::get('/index', [InstitucionController::class, 'index'])->name('Institucion.index');
    Route::post('/destroy', [InstitucionController::class, 'destroy'])->name('Institucion.destroy');
    Route::post('/store', [InstitucionController::class, 'store'])->name('Institucion.store');
    Route::get('/show', [InstitucionController::class, 'show'])->name('Institucion.show');
});

/************************************ ALUMNO *****************/
Route::group(['prefix' => 'Alumno', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [AlumnoController::class, 'list'])->name('Alumno.list');
    Route::get('/index', [AlumnoController::class, 'index'])->name('Alumno.index');
    Route::post('/destroy', [AlumnoController::class, 'destroy'])->name('Alumno.destroy');
    Route::post('/store', [AlumnoController::class, 'store'])->name('Alumno.store');
    Route::get('/show', [AlumnoController::class, 'show'])->name('Alumno.show');
    Route::post('/watch', [AlumnoController::class, 'watch'])->name('Alumno.watch');
});

/************************************ TipoReporte *****************/
Route::group(['prefix' => 'TipoReporte', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [TipoReporteController::class, 'list'])->name('TipoReporte.list');
    Route::get('/index', [TipoReporteController::class, 'index'])->name('TipoReporte.index');
    Route::post('/destroy', [TipoReporteController::class, 'destroy'])->name('TipoReporte.destroy');
    Route::post('/store', [TipoReporteController::class, 'store'])->name('TipoReporte.store');
    Route::get('/show', [TipoReporteController::class, 'show'])->name('TipoReporte.show');
    Route::post('/generate', [TipoReporteController::class, 'generate'])->name('TipoReporte.generate');
});

/************************************ Crear certificado convenio *****************/
Route::group(['prefix' => 'CreateInst', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [CreateInstController::class, 'list'])->name('CreateInst.list');
    Route::get('/index', [CreateInstController::class, 'index'])->name('CreateInst.index');
    Route::get('/filtrado', [CreateInstController::class, 'filtrado'])->name('CreateInst.filtrado');
    Route::post('/destroy', [CreateInstController::class, 'destroy'])->name('CreateInst.destroy');
    Route::post('/store', [CreateInstController::class, 'store'])->name('CreateInst.store');
    Route::get('/show', [CreateInstController::class, 'show'])->name('CreateInst.show');
    Route::post('/createcert', [CreateInstController::class, 'createcert'])->name('CreateInst.createcert');
});

/************************************ Crear certificado programa *****************/
Route::group(['prefix' => 'CreateProg', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [CreateProgController::class, 'list'])->name('CreateProg.list');
    Route::get('/index', [CreateProgController::class, 'index'])->name('CreateProg.index');
    Route::get('/filtrado', [CreateProgController::class, 'filtrado'])->name('CreateProg.filtrado');
    Route::post('/destroy', [CreateProgController::class, 'destroy'])->name('CreateProg.destroy');
    Route::post('/store', [CreateProgController::class, 'store'])->name('CreateProg.store');
    Route::get('/show', [CreateProgController::class, 'show'])->name('CreateProg.show');
    Route::post('/createcert', [CreateProgController::class, 'createcert'])->name('CreateProg.createcert');
});

/************************************ Crear certificado diagnostico *****************/
Route::group(['prefix' => 'CreateDiag', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [CreateDiagController::class, 'list'])->name('CreateDiag.list');
    Route::get('/index', [CreateDiagController::class, 'index'])->name('CreateDiag.index');
    Route::get('/filtrado', [CreateDiagController::class, 'filtrado'])->name('CreateDiag.filtrado');
    Route::post('/destroy', [CreateDiagController::class, 'destroy'])->name('CreateDiag.destroy');
    Route::post('/store', [CreateDiagController::class, 'store'])->name('CreateDiag.store');
    Route::get('/show', [CreateDiagController::class, 'show'])->name('CreateDiag.show');
    Route::post('/createcert', [CreateDiagController::class, 'createcert'])->name('CreateDiag.createcert');
});

/************************************ Crear certificado instituto diagnostico *****************/
Route::group(['prefix' => 'CreateIDiag', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [CreateIDiagController::class, 'list'])->name('CreateIDiag.list');
    Route::get('/index', [CreateIDiagController::class, 'index'])->name('CreateIDiag.index');
    Route::get('/filtrado', [CreateIDiagController::class, 'filtrado'])->name('CreateIDiag.filtrado');
    Route::post('/destroy', [CreateIDiagController::class, 'destroy'])->name('CreateIDiag.destroy');
    Route::post('/store', [CreateIDiagController::class, 'store'])->name('CreateIDiag.store');
    Route::get('/show', [CreateIDiagController::class, 'show'])->name('CreateIDiag.show');
    Route::post('/createcert', [CreateIDiagController::class, 'createcert'])->name('CreateIDiag.createcert');
});

/************************************ Crear certificado supletorio *****************/
Route::group(['prefix' => 'CreateSuple', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [CreateSupleController::class, 'list'])->name('CreateSuple.list');
    Route::get('/index', [CreateSupleController::class, 'index'])->name('CreateSuple.index');
    Route::post('/destroy', [CreateSupleController::class, 'destroy'])->name('CreateSuple.destroy');
    Route::post('/store', [CreateSupleController::class, 'store'])->name('CreateSuple.store');
    Route::get('/show', [CreateSupleController::class, 'show'])->name('CreateSuple.show');
    Route::post('/createcert', [CreateSupleController::class, 'createcert'])->name('CreateSuple.createcert');
});


/************************************ Crear certificado diagnostico convalidacion *****************/
Route::group(['prefix' => 'CreateConv', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [CreateConvController::class, 'list'])->name('CreateConv.list');
    Route::get('/index', [CreateConvController::class, 'index'])->name('CreateConv.index');
    Route::post('/destroy', [CreateConvController::class, 'destroy'])->name('CreateConv.destroy');
    Route::post('/store', [CreateConvController::class, 'store'])->name('CreateConv.store');
    Route::get('/show', [CreateConvController::class, 'show'])->name('CreateConv.show');
    Route::post('/createcert', [CreateConvController::class, 'createcert'])->name('CreateConv.createcert');
});

/************************************ Exportar Excel *****************/
Route::group(['prefix' => 'Export', 'middleware' => 'auth:api'], function () {
    Route::get('/index', [ExportController::class, 'index'])->name('Export.index');
    Route::get('/list', [ExportController::class, 'list'])->name('Export.list');
    Route::get('/exportfaltantes', [ExportController::class, 'exportfaltantes'])->name('Export.exportfaltantes');
    Route::get('/exportcertificados', [ExportController::class, 'exportcertificados'])->name('Export.exportcertificados');
    Route::post('/exportpdfcertificados', [ExportController::class, 'exportpdfcertificados'])->name('Export.exportpdfcertificados');
    Route::post('/exportpdffaltantes', [ExportController::class, 'exportpdffaltantes'])->name('Export.exportpdffaltantes');
});

/************************************ Rutas para Idioma *****************/
Route::group(['prefix' => 'Idioma', 'middleware' => 'auth:api'], function () {
    Route::get('/list', [IdiomaController::class, 'list'])->name('Idioma.list');
    Route::get('/index', [IdiomaController::class, 'index'])->name('Idioma.index');
    Route::post('/destroy', [IdiomaController::class, 'destroy'])->name('Idioma.destroy');
    Route::post('/store', [IdiomaController::class, 'store'])->name('Idioma.store');
    Route::get('/show', [IdiomaController::class, 'show'])->name('Idioma.show');
});
/************************************ Rutas Json *****************/

Route::group(['prefix' => 'JsonPlan', 'middleware' => 'auth:api'], function () {
    Route::post('/guardar', [JsonPlanController::class, 'guardar'])->name('JsonPlan.guardar');
    Route::get('/cargar', [JsonPlanController::class, 'cargar'])->name('JsonPlan.cargar');
    Route::post('/finalizar-combinado', [JsonPlanController::class, 'finalizarCombinado'])->name('JsonPlan.finalizarCombinado');
    Route::post('/guardar-temporal', [JsonPlanController::class, 'guardarTemporal'])->name('JsonPlan.guardarTemporal');
    Route::post('/registrar-observaciones', [JsonPlanController::class, 'registrarObservaciones'])->name('JsonPlan.registrarObservaciones');
});


/************************************ PLAN REPORTE *****************/
Route::group(['prefix' => 'PlanReporte', 'middleware' => 'auth:api'], function () {
    Route::get('/generar/{id}', [PlanReporteController::class, 'generar'])->name('PlanReporte.generar');
    Route::post('/generar-temporal', [PlanReporteController::class, 'generarTemporal']);
    Route::post('/reporte-temporal', [PlanReporteController::class, 'generarTemporalDesdePlanes']);

    // ✅ Nueva ruta para el botón "Ver Reportes"
    Route::post('/reporte-general', [PlanReporteController::class, 'generarReporteGeneral']);
});
