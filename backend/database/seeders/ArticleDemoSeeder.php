<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleDemoSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::firstOrCreate(
            ['email' => 'a.diallo@ucad.sn'],
            [
                'name' => 'Pr. Amadou Diallo',
                'password' => 'fastef2024',
                'role' => 'teacher',
                'locale' => 'fr',
                'bio' => 'Professeur en Sciences de l\'Éducation, spécialiste des pédagogies actives.',
            ]
        );

        Article::firstOrCreate(
            ['title' => 'Vers une pédagogie inclusive dans les universités africaines'],
            [
                'slug' => Str::slug('Vers une pédagogie inclusive dans les universités africaines').'-'.Str::random(5),
                'body' => '<p>L\'inclusion éducative représente aujourd\'hui l\'un des défis majeurs des systèmes universitaires africains. Face à la diversité croissante des profils étudiants (étudiants en situation de handicap, primo-arrivants, apprenants en zone rurale), les établissements d\'enseignement supérieur doivent repenser leurs pratiques pédagogiques.</p><h2>Enjeux et définition</h2><p>La pédagogie inclusive vise à adapter l\'enseignement aux besoins de chacun, sans exclure ni stigmatiser. Elle s\'appuie sur trois piliers : l\'accessibilité physique et numérique, la flexibilité des méthodes d\'évaluation, et la formation continue des enseignants.</p><h2>Expériences au sein de la FASTEF</h2><p>Depuis 2022, la FASTEF a initié plusieurs projets pilotes visant à universaliser l\'accès à ses contenus pédagogiques. Parmi eux, la mise en ligne de ressources sous-titrées, la création de groupes de soutien inter-promotions, et l\'adaptation des évaluations pour les étudiants à besoins spécifiques.</p><p>Ces initiatives ont permis d\'augmenter de 18 % le taux de réussite des étudiants concernés lors des deux dernières années académiques.</p><h2>Conclusion</h2><p>L\'inclusion n\'est pas une option mais une nécessité pour bâtir des systèmes éducatifs équitables et performants. La FASTEF s\'inscrit dans cette dynamique en faisant de l\'accessibilité une priorité institutionnelle.</p>',
                'category' => 'Pédagogie',
                'lang' => 'fr',
                'status' => 'published',
                'author_id' => $author->id,
            ]
        );
    }
}
