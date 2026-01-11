<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Illuminate\Http\Request;

use function Livewire\Volt\js;

class EtudiantController extends Controller
{
    //creation d'un etudiant
    public function create(Request $request){
       // empecher les champs vide
       /**$validate = $request->validate([
        'nom' => 'required|max:15',
        'surname' => 'required|max:15',
        'email' => 'required|max: 23'
    ]); */

        $etudiant = new Etudiant();
        $etudiant->name=$request->name;
        $etudiant->surname=$request->surname;
        $etudiant->email=$request->email;
        $etudiant->save();
        if($etudiant){
            
            return "creation  reussi";
        }else{
            return " erreur de creation";
        }
        

        
    }
    //afficher tous les etudiants
    public function affiche(){
    
        $etudiant = Etudiant:: all();
        if($etudiant){
            return $etudiant;
        }else{
            return " aucun etudiants";
        }
        
        
    }
    //rechercher un etudiant
    public function search($id){
    
        $etudiant = Etudiant::find ($id);
        //$etudiant = Etudiant::where('id',$id)->get();
        if ($etudiant){
            return $etudiant;
        }else{
            return "etudiant pas trouver";
        }
        
        
    }
    /// modifier un etudiant
    public function update($id,Request $request){
    
        //$etudiant = Etudiant::where('id',$id)->get()->first();
        $etudiant = Etudiant::find ($id);
        if ($etudiant){
            $etudiant->name=$request->name;
            $etudiant->surname=$request->surname;
            $etudiant->email=$request->email;
            $etudiant->statut=!$etudiant->statut;
            $etudiant->save();
            return "modification reusir";
        }else{
            return "etudiant pas trouver";
        }
        
        
    }
    /// supprimer un etudiant
    public function destroy($id){
    
        $etudiant = Etudiant::find($id);
        if ($etudiant){
            $etudiant->delete();
            return "suppression reussir";
        }else{
            return "erreur";
        }
        
        
    }





}
