<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class ClientController extends Controller

{

    public function displayGreetings()
    {
        $name = 'Adrian Mark Cabic';
        $address = 'SCC, Pangasinan';

        return view('greetings', compact('name', 'address'));
    }
        public function displayProfile() {
            $user = User::with('profile')->latest('id')->first();
            return view('userProfile', ['user' => $user]);
        }

        public function displayDashboard()
        {
            return view('clientDashboard');
        }

        public function displayAboutUs()
        {
            return view('clientAboutUs');
        }

        public function index()
    {
        //
        $grade = 75;
        $clients = [
            [
                'name' => 'Mark Cabic',
                'course' => 'BSIT',
                'address' => 'SCC, Pangasinan',
                'grade' => 85
            ],
            [
                'name' => 'Adrian Cabic',
                'course' => 'BSIT',
                'address' => 'SCC, Pangasinan',
                'grade' => 72
            ],
            [
                'name' => 'Adrian Mark Cabic',
                'course' => 'BSIT',
                'address' => 'SCC, Pangasinan',
                'grade' => 90
            ]
        ];
        
        return view("client")->with('grade', $grade)->with('clients', $clients);

        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
