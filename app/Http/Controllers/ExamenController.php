<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Coefficient;
use App\Models\Etudiant;
use App\Models\Examen;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ExamenController extends Controller
{
    public function index(Request $request){
        $etudiants = Etudiant::orderBy('id', 'desc')->get(); // Modification ici pour afficher les derniers étudiants en premier
        $matieres = Matiere::all();
        $idMatiere = $request->get('id_matiere');
        $examens = Examen::with(['etudiant_ao_aminy_model_examen', 'matiere_ao_aminy_model_examen'])
                            ->when($idMatiere, function($query) use ($idMatiere){
                                return $query->where('id_matiere', $idMatiere);
                            })
                            ->orderBy('id', 'desc') // Modification ici pour afficher les derniers examens en premier
                            ->paginate(6);

        return view('examens.index', compact('examens', 'etudiants', 'matieres', 'idMatiere'));
    }

    public function create(Request $request){
        $user = Auth::user();

        // Vérifier si l'utilisateur est enseignant et limiter à sa matière et classe
        if ($user->role === 'enseignant') {
            $id_matiere = $request->get('id_matiere');
            $id_classe = $request->get('id_classe');
            if ($id_matiere != $user->matiere_id || $id_classe != $user->classe_id) {
                return redirect()->back()->withErrors(['message' => 'Vous n\'êtes pas autorisé à accéder à cette matière ou classe.']);
            }
        }

        $id_matiere = $request->get('id_matiere');//recupere l'id de la classe
        $id_classe = $request->get('id_classe');
        $classes = Classe::find($id_classe);
        $etudiants = Etudiant::where('id_classe', $id_classe)->get();//recupere les etudiants de la classe selectionne
        $matieres = Matiere::find($id_matiere);

        $examens = Examen::where('id_matiere', $id_matiere)
                        ->whereHas('etudiant_ao_aminy_model_examen', function($query) use ($id_classe){
                            $query->where('id_classe', $id_classe);
                        })
                        ->get();

        return view('examens.create', compact('etudiants', 'matieres', 'id_classe', 'id_matiere', 'examens', 'classes'));
    }

    public function store(Request $request)
{
    $user = Auth::user();

    // Vérifier si l'utilisateur est enseignant et limiter à sa matière
    if ($user->role === 'enseignant' && $request->id_matiere != $user->matiere_id) {
        return redirect()->back()->withErrors(['message' => 'Vous n\'êtes pas autorisé à ajouter des notes pour cette matière.']);
    }

    $currentDate = Carbon::now(); // Date actuelle
    $trimesters = [
        'Trimestre I' => '2024-12-31',
        'Trimestre II' => '2025-05-31',
        'Trimestre III' => '2025-08-30',
    ];

    $trimestre = $request->input('trimestre');

    // Vérifiez si la date limite pour le trimestre est dépassée
    if (isset($trimesters[$trimestre]) && $currentDate->isBefore(Carbon::parse($trimesters[$trimestre]))) {
        return redirect()->back()->withErrors(['message' => 'La date limite pour ajouter des notes pour ' . $trimestre . ' n\'est pas encore atteinte.']);
    }

    // Validation des données avec messages personnalisés
    $request->validate([
        'id_classe' => 'required|exists:classes,id',
        'id_matiere' => 'required|exists:matieres,id',
        'id_etudiant' => 'required|exists:etudiants,id',
        'trimestre' => 'required|in:Trimestre I,Trimestre II,Trimestre III',
        'note' => 'nullable|numeric|min:0|max:20',
    ], [
        'note.max' => 'La note ne peut pas être supérieure à 20.', // Message personnalisé
        'note.min' => 'La note doit être au moins 0.', // Message personnalisé
    ]);

    // Vérifier si la note est supérieure à 20 (cette vérification est redondante ici)
    if ($request->note > 20) {
        return redirect()->back()->withErrors(['message' => 'La note ne peut pas être supérieure à 20.']);
    }

    // Vérifier si le coefficient existe pour cette matière et classe
    $coefficient = Coefficient::where('id_matiere', $request->id_matiere)
                            ->where('id_classe', $request->id_classe)
                            ->first();

    if (!$coefficient) {
        return redirect()->back()->with('error', 'La matière sélectionnée n\'a pas encore de coefficient, veuillez se rediriger vers le coefficient et choisir le coefficient pour la matière.');
    }

    // Enregistrer ou mettre à jour la note pour le trimestre sélectionné
    if ($request->note !== null) {
        Examen::updateOrCreate(
            ['id_etudiant' => $request->id_etudiant, 'id_matiere' => $request->id_matiere, 'trimestre' => $request->trimestre],
            ['note' => $request->note]
        );
    }

    return redirect()->back()->with('success', 'La note a été enregistrée avec succès.');
}

    public function selectClass() {
        $user = Auth::user();
        if ($user->role === 'enseignant') {
            $classes = Classe::where('id', $user->classe_id)->get();
        } else {
            $classes = Classe::all(); // Assurez-vous d'avoir un modèle Classe
        }
        return view('examens.select_class', compact('classes'));
    }

    public function selectMatiere(Request $request) {
        $user = Auth::user();
        $id_classe = $request->get('id_classe');

        // Si l'utilisateur est enseignant, limiter aux matières qu'il enseigne et à sa classe
        if ($user->role === 'enseignant') {
            $matieres = Matiere::where('id', $user->matiere_id)->get();
            // Vérifier si la classe correspond à celle de l'enseignant
            if ($user->classe_id != $id_classe) {
                return redirect()->back()->withErrors(['message' => 'Vous n\'êtes pas autorisé à accéder à cette classe.']);
            }
        } else {
            $matieres = Matiere::all(); // Vous pouvez filtrer par classe si nécessaire
        }

        return view('examens.select_matiere', compact('matieres', 'id_classe'));
    }

    public function showBulletin($id_etudiant, $id_classe){
        // Récupérer les examens de l'élève pour la classe spécifiée
        $examens = Examen::where('id_etudiant', $id_etudiant)
            ->whereHas('etudiant_ao_aminy_model_examen', function($query) use ($id_classe) {
                $query->where('id_classe', $id_classe);
            })
            ->with(['matiere_ao_aminy_model_examen', 'matiere_ao_aminy_model_examen.coefficients']) // Charger les matières et les coefficients
            ->get();

        // Initialiser les notes par matière et par trimestre
        $notes = [];
        $moyennesTrimestre = [
            'Trimestre I' => ['total' => 0, 'coefficients' => 0],
            'Trimestre II' => ['total' => 0, 'coefficients' => 0],
            'Trimestre III' => ['total' => 0, 'coefficients' => 0],
        ];
        $totalMatieres = 0;

        // Organiser les notes par matière et par trimestre
        foreach ($examens as $examen) {
            $matiereNom = $examen->matiere_ao_aminy_model_examen->nom;

            if (!isset($notes[$matiereNom])) {
                // Récupérer le coefficient pour la matière et la classe
                $coefficient = Coefficient::where('id_matiere', $examen->id_matiere)
                    ->where('id_classe', $id_classe)
                    ->first();

                $notes[$matiereNom] = [
                    'Trimestre I' => null,
                    'Trimestre II' => null,
                    'Trimestre III' => null,
                    'coefficient' => $coefficient ? $coefficient->coef : 1, // Utiliser 1 si pas de coefficient
                ];
            }

            // Assigner la note au bon trimestre
            $notes[$matiereNom][$examen->trimestre] = $examen->note * $notes[$matiereNom]['coefficient']; // Note pondérée

            // Ajouter la note au total et le coefficient
            if ($examen->note !== null) {
                $moyennesTrimestre[$examen->trimestre]['total'] += $examen->note * $notes[$matiereNom]['coefficient'];
                $moyennesTrimestre[$examen->trimestre]['coefficients'] += $notes[$matiereNom]['coefficient'];
            }
        }


        // Calculer la moyenne générale
        $moyenneGenerale = 0;
        $totalCoefficients = 0;

        foreach ($moyennesTrimestre as $trimestre => $data) {
            if ($data['coefficients'] > 0) {
                $moyennesTrimestre[$trimestre]['moyenne'] = $data['total'] / $data['coefficients'];
            } else {
                $moyennesTrimestre[$trimestre]['moyenne'] = 0;
            }
            $totalCoefficients += $data['coefficients'];
            $moyenneGenerale += $moyennesTrimestre[$trimestre]['moyenne'] * $data['coefficients'];
        }

        $totalEtudiant = Etudiant::where('id_classe', $id_classe)->count();

        // Calculer la moyenne générale sur 20
        $moyenneGenerale = $totalCoefficients > 0 ? $moyenneGenerale / $totalCoefficients : 0;

        // Calculer le rang de l'élève
        $etudiants = Examen::selectRaw('AVG(note) as moyenne, id_etudiant')
            ->whereHas('etudiant_ao_aminy_model_examen', function($query) use ($id_classe) {
                $query->where('id_classe', $id_classe);
            })
            ->groupBy('id_etudiant')
            ->orderBy('moyenne', 'desc')
            ->get();

        // Trouver le rang de l'élève
        $rang = $etudiants->pluck('id_etudiant')->search($id_etudiant) + 1; // Rang commence à 1

        return view('bulletins.index', compact('examens', 'notes', 'moyennesTrimestre', 'rang', 'totalMatieres', 'moyenneGenerale', 'totalEtudiant'));
    }
}
