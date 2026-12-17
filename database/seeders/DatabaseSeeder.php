<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['name' => 'Integrante 1', 'email' => 'integrante1@cv.local', 'title' => 'Desarrollo de software', 'bio' => 'Perfil de demostración. Reemplazar por la presentación profesional del integrante.', 'education' => 'Formación académica por completar.'],
            ['name' => 'Integrante 2', 'email' => 'integrante2@cv.local', 'title' => 'Tecnología e innovación', 'bio' => 'Perfil de demostración. Reemplazar por la presentación profesional del integrante.', 'education' => 'Formación académica por completar.'],
            ['name' => 'Integrante 3', 'email' => 'integrante3@cv.local', 'title' => 'Desarrollo web', 'bio' => 'Perfil de demostración. Reemplazar por la presentación profesional del integrante.', 'education' => 'Formación académica por completar.'],
        ];

        foreach ($members as $index => $member) {
            $user = User::updateOrCreate(['email' => $member['email']], [
                'name' => $member['name'],
                'password' => Hash::make('Demo-CV-2026!'),
            ]);
            $profile = $user->perfil()->updateOrCreate([], [
                'nombre_completo' => $member['name'],
                'titulo' => $member['title'],
                'biografia' => $member['bio'],
                'formacion' => $member['education'],
                'foto_url' => null,
            ]);

            $profile->cursos()->updateOrCreate(['nombre' => 'Curso de demostración ' . ($index + 1)], ['institucion' => 'Por completar', 'descripcion' => 'Reemplazar con un curso aprobado.']);
            $profile->habilidades()->updateOrCreate(['nombre' => 'Habilidad por completar'], ['nivel' => 'Intermedio']);
            $profile->proyectos()->updateOrCreate(['nombre' => 'Proyecto de demostración'], ['descripcion' => 'Reemplazar con un proyecto desarrollado.']);
        }
    }
}
