<?php

namespace App\Http\Controllers;

use App\Models\Tache;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class TacheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Liste des taches ici
        // return view ('taches.liste_tache');
        // $taches = Tache::all();
        // return view('taches.liste_tache', compact('taches'));
        return view('taches.profile');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //le formulaire des taches
        return view('taches.ajouter_tache');
    }

    //  public function index()
    // {
    //     //le formulaire des taches
    //     return view('taches.profile');
    // }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //sauvegarder des donnees
        $datas = $request->validate([
            'titre' => 'required|string',
            'description' => 'nullable',
            'date_tache' => 'required|date',
        ]);
        /*$tache = new Tache();
        $tache->titre = $request->titre;
        $tache->description = $request->description;
        $tache->statut = $request->statut;
        $tache->date_tache = $request->date_tache;*/

        // $tache = new tache([
        //     "titre" => $request->get('titre'),
        //     "description" => $request->get('description'),
        //     "statut" => $request->get('statut'),
        //     "date_tache" => $request->get('date_tache'),
        // ]);
        // $tache->save();

        Tache::create($datas);


        return redirect()->route('taches.index')->with('success', 'enregistrement reussi avec succès !!!');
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
    public function edit($id)
    {
        //
        //return redirect('/taches')->with('success', 'modification reussie avec succès !!!');
        $taches = Tache::findOrFail($id);
        return view('/taches.edit_tache', compact('taches'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $tache = Tache::findOrFail($id);

        $tache->update([
            "titre" => $request->titre,
            "description" => $request->description,
            // "statut" => $request->statut,
            "date_tache" => $request->date_tache,
        ]);
        // dd($request->all());
        // $tache->save();

        return redirect()->route('taches.index')->with('success', 'tache modifiée avec succès!!!!');
        /* return redirect('/taches.index')->with('success', 'modification reussie avec succès !!!'); 
        {
            $post = Post::findOrFail($id);

            $post->update([
                'title' => $request->title,
                'content' => $request->content,
            ]);

            return redirect()->route('posts.index')->with('success', 'Post modifié');
        }*/
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //La suppression d'un enregistrement
        $taches = Tache::findOrFail($id);
        $taches->delete();
        return redirect()->route('taches.index')->with('success', 'suppression reussie !!!');
    }

    //fonction pour changer le staut des taches dans le modal
    public function updateStatut($id)
    {
        // dd($request->all());
        $tache = Tache::find($id);

        if ($tache) {
            $tache->statut = $tache->statut == 1 ? 0 : 1;
            $tache->save();
        }

        return redirect()->route('taches.index')->with('success', 'Statut modifié avec succès !!!!');
    }
}
