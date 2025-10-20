<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Status;

class statusController extends Controller
{
    public function index() {
        $status = $this->getStatus();
        return view('status', compact('status'));
    }

    private function getStatus() {
        $status = Status::all();
        return $status;
    }

    public function storeStatus(Request $request) {
        $request->validate(['name' => 'required|string|max:255']);

        Status::create([
            'nome'=> $request->input('name'),
        ]);

        return redirect()->back()->with('success', 'Status inserido com sucesso!');
    }
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);

        $status = Status::findOrFail($id);

        $status->update([
            'nome' => $request->input('name'),
        ]);

        return redirect()->back()->with('success', 'Status atualizado com sucesso!');
    }

    public function deleteStatus($id) {
        $status = Status::findOrFail($id);
        $status->delete();

        return redirect()->back()->with('success', 'Status removido com sucesso!');
    }
}
