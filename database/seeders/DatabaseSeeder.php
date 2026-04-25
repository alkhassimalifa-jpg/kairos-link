<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\StudentProfile;
use App\Models\Offer;
use App\Models\Application;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin ──────────────────────────────────────────────────────────────
        $admin = User::create([
            'name'     => 'Administrateur Kairos',
            'email'    => 'admin@kairos.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // ── Students ───────────────────────────────────────────────────────────
        $studentsData = [
            [
                'name'         => 'Amina Benali',
                'email'        => 'amina@etudiant.com',
                'filiere'      => 'Informatique',
                'niveau'       => 'Master 2',
                'bio'          => 'Passionnée par le développement web et l\'IA. Cherche un stage pour mettre en pratique mes compétences.',
                'phone'        => '+212 600 111 222',
                'linkedin'     => 'https://linkedin.com/in/amina-benali',
                'github'       => 'https://github.com/amina-benali',
                'competences'  => ['Laravel', 'Vue.js', 'MySQL', 'Python', 'Docker'],
                'projets'      => [
                    ['titre' => 'Plateforme e-learning', 'description' => 'Application web de cours en ligne développée avec Laravel et Vue.js', 'technologies' => ['Laravel', 'Vue.js', 'MySQL']],
                    ['titre' => 'Chatbot IA', 'description' => 'Bot conversationnel en Python avec NLP', 'technologies' => ['Python', 'NLP', 'Flask']],
                ],
                'score'        => 87.5,
            ],
            [
                'name'         => 'Karim Mansouri',
                'email'        => 'karim@etudiant.com',
                'filiere'      => 'Finance',
                'niveau'       => 'Licence 3',
                'bio'          => 'Étudiant en finance avec une forte appétence pour l\'analyse de données financières.',
                'phone'        => '+212 600 333 444',
                'linkedin'     => 'https://linkedin.com/in/karim-mansouri',
                'competences'  => ['Excel', 'Power BI', 'Comptabilité', 'Analyse financière', 'SQL'],
                'projets'      => [
                    ['titre' => 'Analyse de portefeuille', 'description' => 'Modèle Excel d\'optimisation de portefeuille boursier', 'technologies' => ['Excel', 'VBA']],
                ],
                'score'        => 62.0,
            ],
            [
                'name'         => 'Sara Tazi',
                'email'        => 'sara@etudiant.com',
                'filiere'      => 'Marketing',
                'niveau'       => 'Master 1',
                'bio'          => 'Créative et analytique, je combine stratégie digitale et data pour des résultats concrets.',
                'phone'        => '+212 600 555 666',
                'linkedin'     => 'https://linkedin.com/in/sara-tazi',
                'portfolio'    => 'https://sara-tazi.com',
                'competences'  => ['SEO', 'Google Ads', 'Photoshop', 'Réseaux sociaux', 'Google Analytics'],
                'projets'      => [
                    ['titre' => 'Campagne SEO e-commerce', 'description' => '+150% de trafic organique en 3 mois', 'technologies' => ['SEO', 'Google Analytics', 'Semrush']],
                    ['titre' => 'Stratégie social media', 'description' => 'Gestion des réseaux sociaux pour une marque locale', 'technologies' => ['Instagram', 'Facebook Ads', 'Canva']],
                ],
                'score'        => 91.0,
            ],
            [
                'name'         => 'Youssef El Amrani',
                'email'        => 'youssef@etudiant.com',
                'filiere'      => 'Informatique',
                'niveau'       => 'Licence 3',
                'bio'          => 'Développeur backend passionné par les architectures microservices et le cloud.',
                'github'       => 'https://github.com/youssef-elamrani',
                'competences'  => ['Java', 'Spring Boot', 'Docker', 'Git', 'REST API'],
                'projets'      => [
                    ['titre' => 'API REST microservices', 'description' => 'Architecture microservices avec Spring Boot et Docker', 'technologies' => ['Java', 'Spring Boot', 'Docker', 'PostgreSQL']],
                ],
                'score'        => 58.0,
            ],
        ];

        foreach ($studentsData as $sd) {
            $user = User::create([
                'name'     => $sd['name'],
                'email'    => $sd['email'],
                'password' => Hash::make('password'),
                'role'     => 'student',
            ]);

            StudentProfile::create([
                'user_id'     => $user->id,
                'filiere'     => $sd['filiere'],
                'niveau'      => $sd['niveau'],
                'bio'         => $sd['bio'] ?? null,
                'phone'       => $sd['phone'] ?? null,
                'linkedin'    => $sd['linkedin'] ?? null,
                'github'      => $sd['github'] ?? null,
                'portfolio'   => $sd['portfolio'] ?? null,
                'competences' => $sd['competences'],
                'projets'     => $sd['projets'] ?? [],
                'score'       => $sd['score'],
            ]);
        }

        // ── Offers ─────────────────────────────────────────────────────────────
        $offersData = [
            [
                'titre'                => 'Développeur Full Stack Laravel / Vue.js',
                'entreprise'           => 'TechMaro Solutions',
                'type'                 => 'stage',
                'localisation'         => 'Casablanca',
                'description'          => "Stage de 6 mois au sein de notre équipe de développement.\n\nVos missions :\n- Participer à la conception et au développement d'applications web\n- Travailler en équipe Agile (Scrum)\n- Rédiger des tests unitaires et fonctionnels\n- Contribuer aux revues de code\n\nProfil recherché : étudiant motivé en Informatique niveau Master avec de bonnes bases Laravel et Vue.js.",
                'competences_requises' => ['Laravel', 'Vue.js', 'MySQL', 'Git'],
                'filiere_ciblee'       => 'Informatique',
                'niveau_cible'         => 'Master 2',
                'duree'                => '6 mois',
                'remuneration'         => '3 000 MAD / mois',
                'date_limite'          => '2025-06-30',
                'statut'               => 'active',
            ],
            [
                'titre'                => 'Analyste Marketing Digital',
                'entreprise'           => 'DigiBoost Agency',
                'type'                 => 'emploi',
                'localisation'         => 'Rabat',
                'description'          => "Poste à temps plein pour gérer et optimiser nos campagnes digitales.\n\nVos responsabilités :\n- Gérer les campagnes Google Ads et Facebook Ads\n- Analyser les performances via Google Analytics\n- Produire des rapports mensuels\n- Définir et exécuter la stratégie SEO\n\nNous cherchons un profil créatif, analytique et autonome.",
                'competences_requises' => ['SEO', 'Google Ads', 'Google Analytics', 'Réseaux sociaux'],
                'filiere_ciblee'       => 'Marketing',
                'niveau_cible'         => 'Master 1',
                'duree'                => 'CDI',
                'remuneration'         => '8 000 MAD / mois',
                'date_limite'          => '2025-05-15',
                'statut'               => 'active',
            ],
            [
                'titre'                => 'Stagiaire Analyste Financier',
                'entreprise'           => 'Banque Populaire',
                'type'                 => 'stage',
                'localisation'         => 'Casablanca',
                'description'          => "Stage au département Finance d'entreprise.\n\nVos missions :\n- Analyser les états financiers de clients corporate\n- Produire des tableaux de bord sous Power BI\n- Assister l'équipe dans les analyses de risque crédit\n\nProfil : Licence 3 Finance, maîtrise Excel avancée requise.",
                'competences_requises' => ['Excel', 'Power BI', 'Analyse financière', 'Comptabilité'],
                'filiere_ciblee'       => 'Finance',
                'niveau_cible'         => 'Licence 3',
                'duree'                => '3 mois',
                'remuneration'         => '2 500 MAD / mois',
                'date_limite'          => '2025-04-30',
                'statut'               => 'active',
            ],
            [
                'titre'                => 'Développeur Backend Java Spring Boot',
                'entreprise'           => 'Innovatech Maroc',
                'type'                 => 'alternance',
                'localisation'         => 'Marrakech',
                'description'          => "Alternance 1 an pour développer nos microservices internes.\n\nVos missions :\n- Concevoir et développer des APIs REST avec Spring Boot\n- Dockeriser les services et gérer les déploiements\n- Participer aux réunions techniques d'architecture\n- Rédiger la documentation technique\n\nEnvironnement : Java 17, Spring Boot 3, Docker, PostgreSQL.",
                'competences_requises' => ['Java', 'Spring Boot', 'Docker', 'REST API', 'Git'],
                'filiere_ciblee'       => 'Informatique',
                'niveau_cible'         => 'Licence 3',
                'duree'                => '1 an',
                'remuneration'         => '4 000 MAD / mois',
                'date_limite'          => '2025-07-01',
                'statut'               => 'active',
            ],
            [
                'titre'                => 'Community Manager Freelance',
                'entreprise'           => 'StartupHub Maroc',
                'type'                 => 'freelance',
                'localisation'         => 'Remote',
                'description'          => "Mission freelance pour gérer notre présence sur les réseaux sociaux.\n\nTâches :\n- Créer et planifier le contenu hebdomadaire\n- Animer la communauté Instagram et LinkedIn\n- Produire des visuels avec Canva ou Photoshop\n- Produire un rapport mensuel d'engagement\n\nDisponibilité : 10-15h / semaine.",
                'competences_requises' => ['Réseaux sociaux', 'Photoshop', 'SEO', 'Google Analytics'],
                'filiere_ciblee'       => 'Marketing',
                'niveau_cible'         => null,
                'duree'                => 'Mission récurrente',
                'remuneration'         => '1 500 MAD / mois',
                'date_limite'          => '2025-05-01',
                'statut'               => 'active',
            ],
        ];

        foreach ($offersData as $od) {
            Offer::create(array_merge($od, ['created_by' => $admin->id]));
        }

        // ── Sample Applications ────────────────────────────────────────────────
        $amina   = User::where('email', 'amina@etudiant.com')->first();
        $sara    = User::where('email', 'sara@etudiant.com')->first();
        $offer1  = Offer::where('titre', 'like', '%Full Stack%')->first();
        $offer2  = Offer::where('titre', 'like', '%Marketing Digital%')->first();
        $offer5  = Offer::where('titre', 'like', '%Community%')->first();

        if ($amina && $offer1) {
            Application::create([
                'user_id'           => $amina->id,
                'offer_id'          => $offer1->id,
                'lettre_motivation' => 'Je suis très motivée par ce stage qui correspond parfaitement à mes compétences en Laravel et Vue.js. Mes projets académiques m\'ont permis de maîtriser ces technologies et je suis prête à les mettre au service de votre équipe.',
                'statut'            => 'retenue',
            ]);
        }

        if ($sara && $offer2) {
            Application::create([
                'user_id'           => $sara->id,
                'offer_id'          => $offer2->id,
                'lettre_motivation' => 'Forte de mon expérience en SEO et Google Ads acquise lors de mes projets académiques, je souhaite rejoindre DigiBoost pour contribuer à vos stratégies digitales.',
                'statut'            => 'acceptee',
            ]);
        }

        if ($sara && $offer5) {
            Application::create([
                'user_id'           => $sara->id,
                'offer_id'          => $offer5->id,
                'statut'            => 'vue',
            ]);
        }
    }
}
