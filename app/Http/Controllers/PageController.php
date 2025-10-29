<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Affiche la page d'accueil
     *
     * @return \Illuminate\View\View
     */
    public function home()
    {
        return view('home');
    }

    /**
     * Affiche la page À propos
     *
     * @return \Illuminate\View\View
     */
    public function about()
    {
        return view('pages.about');
    }

    /**
     * Affiche la page des services
     *
     * @return \Illuminate\View\View
     */
    public function services()
    {
        return view('pages.services');
    }

    /**
     * Affiche la page du blog
     *
     * @return \Illuminate\View\View
     */
    public function blog()
    {
        return view('pages.blog');
    }

    /**
     * Affiche la page de contact
     *
     * @return \Illuminate\View\View
     */
    public function contact()
    {
        return view('pages.contact');
    }

    /**
     * Traite la recherche
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        
        // Ici, vous pouvez ajouter la logique de recherche
        // Par exemple, rechercher dans les articles, services, etc.
        
        return view('pages.search', [
            'query' => $query,
            'results' => [], // Résultats de la recherche
        ]);
    }
}
