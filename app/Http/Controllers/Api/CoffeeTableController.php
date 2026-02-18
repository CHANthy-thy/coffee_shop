<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CoffeeTable;
use Illuminate\Http\Request;

class CoffeeTableController extends Controller
{
    public function index()
    {
        return response()->json(CoffeeTable::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'qr_code' => ['required', 'string', 'max:255', 'unique:tables,qr_code'],
        ]);

        $table = CoffeeTable::create($data);

        return response()->json($table, 201);
    }

    public function show(CoffeeTable $table)
    {
        return response()->json($table);
    }

    public function update(Request $request, CoffeeTable $table)
    {
        $data = $request->validate([
            'qr_code' => ['required', 'string', 'max:255', 'unique:tables,qr_code,' . $table->id],
        ]);

        $table->update($data);

        return response()->json($table);
    }

    public function destroy(CoffeeTable $table)
    {
        $table->delete();

        return response()->noContent();
    }
}
