<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Perfil;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class PerfilController extends Controller
{
    private const DETAILS = ['cursos', 'habilidades', 'experiencias', 'proyectos'];

    public function index(): JsonResponse
    {
        return response()->json(Perfil::select(['id', 'user_id', 'nombre_completo', 'foto_url', 'titulo', 'biografia'])
            ->withCount(self::DETAILS)->orderBy('id')->get());
    }

    public function show(int $id): JsonResponse
    {
        $profile = Perfil::with(self::DETAILS)->find($id);
        return $profile ? response()->json($profile) : response()->json(['message' => 'Perfil no encontrado.'], 404);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $profile = Perfil::find($id);
        if (!$profile) return response()->json(['message' => 'Perfil no encontrado.'], 404);
        if ((int) $profile->user_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'No tienes permiso para modificar este perfil.'], 403);
        }
        $data = Validator::make($request->all(), [
            'nombre_completo' => ['sometimes', 'required', 'string', 'max:255'],
            'foto_url' => ['sometimes', 'nullable', 'url:http,https', 'max:2048'],
            'titulo' => ['sometimes', 'nullable', 'string', 'max:255'],
            'biografia' => ['sometimes', 'nullable', 'string', 'max:5000'],
            'formacion' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ])->validate();
        $profile->update($data);
        return response()->json($profile->fresh()->load(self::DETAILS));
    }
}
