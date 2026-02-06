<?php

namespace App\Http\Controllers;

use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $requests = SupportRequest::with('user')
            ->orderByDesc('created_at')
            ->get();

        $users = User::all();

        return view('admin.index', compact('requests','users'));
    }

    public function approve($id)
    {
        $req = SupportRequest::findOrFail($id);
        $req->status = 'approved';
        $req->save();

        // якщо заявка на курʼєра або заклад — міняємо роль
        if($req->type === 'courier'){
            $req->user->update(['role'=>'courier']);
        }

        if($req->type === 'restaurant'){
            $req->user->update(['role'=>'owner']);
        }

        return back();
    }

    public function reject($id)
    {
        SupportRequest::where('id',$id)->update(['status'=>'rejected']);
        return back();
    }

    public function changeRole(Request $r,$id)
    {
        User::where('id',$id)->update([
            'role'=>$r->role
        ]);

        return back();
    }
}
