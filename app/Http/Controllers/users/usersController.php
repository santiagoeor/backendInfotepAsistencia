<?php

namespace App\Http\Controllers\users;

use App\Traits\SavePdfImageTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\users\Users;
use App\Models\guias\guias_turisticos;
use Illuminate\Support\Facades\Hash;

class usersController extends Controller
{
    use SavePdfImageTrait;


    public function index()
    {
        $users = Users::orderBy('email', 'asc')
            ->get();

        return response()->json($users);
    }

    public function search(Request $request)
    {
        $searchTerm = $request->search;

        $users = Users::query()
            ->where('email', 'like', '%' . $searchTerm . '%')
            ->orderBy('email', 'asc')
            ->get();

        return response()->json($users);
    }

    public function validateUniqueUser(Request $request)
    {
        $email = $request->email;

        $users = Users::query()->where('email', '=', '' . $email . '')->get();

        return response()->json($users);
    }

    public function validateUniqueUpdateUser(Request $request)
    {

        $id_user = $request->idUser;
        $email = $request->email_user;

        $user = Users::query()->where('email', '=', '' . $email . '')->get();

        $users = $user->pluck('id')->toArray();

        $id_user_update = Users::find($id_user);
        $id_user_actual = $id_user_update->id;

        if (in_array($id_user_actual, $users)) {
            $users_valid = [];
        } else {
            $users_valid = $user;
        }

        return response()->json($users_valid);
    }

    public function show($id = 0)
    {
        if ($id <= 0) {
            return response()->json([
                'error' => 'must send the user id'
            ], 404);
        }

        $users = Users::find($id);
        if (is_null($users)) {
            return response()->json([
                'error' => 'could not be performed correctly with this id ' . $id . ''
            ], 404);
        }

        return response()->json($users);
    }

    public function create(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email|unique:users,email|min:6',
                'password' => 'required|min:6',
                'tipo_usuario' => 'required|integer',
                'foto_usuario' => 'required|image|max:10240',
                'state' => 'required|integer',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        $url_image = 'storage/users';
        $image = $request->file('foto_usuario');
        $image_url = $this->savePdfImage($url_image, $image);

        $user = new Users();
        $user->email = $request->input('email');
        $user->password = Hash::make($request->input('password'));
        $user->tipo_usuario = 2;
        $user->foto_usuario = $image_url;
        $user->state = $request->input('state');
        $user->save();

        return response()->json([
            'ok' => 'Usuario Creado',
            'url_image' => $image_url
        ], 201);
    }

    public function update(Request $request, $id = 0)
    {
        try {
            $request->validate([
                'email' => 'required|email|min:6',
                'password' => 'required|min:6',
                'tipo_usuario' => 'required|integer',
                'foto_usuario' => 'required|image|max:10240',
                'state' => 'required|integer',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        if ($id <= 0) {
            return response()->json([
                'error' => 'must send the user id'
            ], 404);
        }
        $user = Users::find($id);
        if (is_null($user)) {
            return response()->json([
                'error' => 'could not be performed correctly with this id ' . $id . ''
            ], 404);
        }

        if ($request->hasFile('foto_usuario')) {
            $url_imagen_delete = $user->photo;
            $this->deleteImage($url_imagen_delete);
            $url = 'storage/users';
            $image = $request->file('foto_usuario');
            $image_url = $this->savePdfImage($url, $image);

            $user->email = $request->email;
            $user->tipo_usuario = $request->input('tipo_usuario');
            $user->photo = $image_url;
            $user->state = $request->input('state');
            $user->save();

            return response()->json([
                'ok' => 'Updated user',
                'url' => $image_url
            ], 201);
        } else {

            $user->email = $request->email;
            $user->tipo_usuario = $request->input('tipo_usuario');
            $user->state = $request->input('state');
            $user->save();

            return response()->json([
                'ok' => 'Updated user'
            ], 201);
        }
    }

    public function update_password(Request $request, $id = 0)
    {
        try {
            $request->validate([
                'password' => 'required|min:6'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        if ($id <= 0) {
            return response()->json([
                'error' => 'must send the user id'
            ], 404);
        }

        $user = Users::find($id);
        if (is_null($user)) {
            return response()->json([
                'error' => 'could not be performed correctly with this id ' . $id . ''
            ], 404);
        }

        $user->password = Hash::make($request->input('password'));
        $user->save();

        return response()->json([
            'ok' => 'updated user password'
        ], 201);
    }

    public function destroy(Request $request, int $id = 0)
    {
        try {
            $request->validate([
                'rol_user' => 'required|integer',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }


        if ($id <= 0) {
            return response()->json([
                'error' => 'must send the user id'
            ], 404);
        }

        $user = Users::find($id);
        if (is_null($user)) {
            return response()->json([
                'error' => 'Could not be performed correctly'
            ], 404);
        }

        $url_imagen_delete = $user->photo;
        $this->deleteImage($url_imagen_delete);

        $user->delete();
        return response()->json([
            'ok' => 'User Deleted'
        ], 204);
    }
}