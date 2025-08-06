<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    public function index() {
        $classRooms = ClassRoom::all();

        return response()
        ->json([
            'calssRooms' => $classRooms
        ]);
    }

    public function store(Request $request) {
        $request->validate([
            'number' => 'required',
            'capacity' => 'required',
            'available_devices' => 'required',
            'status' => 'required',
            'tenant_id' => 'required',
            'images' => 'required',
        ]);

        $classRoom = ClassRoom::create([
            'number' => $request->number,
            'capacity' => $request->capacity,
            'available_devices' => $request->available_devices,
            'status' => $request->status,
            'tenant_id' => $request->tenant_id,
            'images' => $request->images
        ]);

        return response()
        ->json([
            'meassage' => 'تم اضافة القاعة بنجاح',
            'calssRoom' => $classRoom
        ]);
    }

    public function show(ClassRoom $id) {

    }

    public function update(Request $request, ClassRoom $id) {
        $data = $request->validate([
            'number' => 'required',
            'capacity' => 'required',
            'available_devices' => 'required',
            'status' => 'required',
            'tenant_id' => 'required',
            'images' => 'required',
        ]);

        $classRoom = ClassRoom::findOrFail($id);

        $classRoom->update($data);

        return response()
        ->json([
            'message' => 'تم تعديل القاعة بنجاح',
            'calssRoom' => $classRoom
        ]);
    }

    public function destroy(ClassRoom $id) {
        $calssRoom = ClassRoom::findOrFail($id);

        $calssRoom->delete();

        return response()
        ->json([
            'message' => 'تم حذف القاعة بنجاح'
        ]);
    }
}
