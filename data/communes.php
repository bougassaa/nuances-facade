<?php
/**
 * Pages communes et départements : /prestation/ravalement-facade-{slug}
 * Spec : docs/superpowers/specs/2026-12-14-pages-communes-design.md (§6.1).
 * Contenu recherché, sourcé et vérifié le 2026-12-14. Chaque fait a sa source dans sections[].sources.
 * Contrôle avant mise en ligne : php tools/check-communes.php
 */
return [
    'vaucluse' => [
        'type' => 'departement',
        'nom' => 'Vaucluse',
        'dep' => '84',
        'lat' => 44.1264,
        'lng' => 4.8031,
        'meta_description' => 'Façadier en Vaucluse : ravalement, enduits à la chaux, nettoyage de façade et joints de pierre du Haut-Vaucluse à Avignon et Carpentras. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre dans le Haut-Vaucluse, à Avignon et alentours, autour de Carpentras et de Vaison-la-Romaine. Dans ce secteur, le bâti ancien a pris la couleur des pierres et des sables du pays. Refaire une façade, c\'est d\'abord retrouver cette teinte.',
        'sections' => [
            [
                'titre' => 'Le bâti traditionnel du Vaucluse et ses couleurs',
                'html' => '<p>La fiche conseil « les couleurs » du CAUE et de l\'UDAP de Vaucluse décrit une palette née du sol : <strong>alluvions de la vallée du Rhône</strong>, collines de calcaire gréseux (la <strong>molasse</strong>), <strong>safre</strong> de l\'Enclave des Papes et ocres du Luberon. Le bâti ancien a été construit avec ces matériaux locaux, ce qui l\'intègre au paysage.</p><p>Traditionnellement, la teinte d\'un enduit venait du sable et des agrégats du mortier : le plus souvent un beige-ocre ou un beige-brun. Les couleurs vives étaient apportées en finition, par un badigeon de chaux teinté aux ocres naturelles. La fiche déconseille de remplacer les enduits anciens à la chaux par des enduits prêts à l\'emploi. Elle met aussi en garde contre les peintures vinyliques, qui abîment de façon irréversible la pierre de taille et les enduits anciens.</p><p>Pour les menuiseries, elle propose des volets en bois peint de ton gris coloré (gris-vert, gris-brun, gris-bleu) ou brun-rouge, et d\'éviter le blanc. Avant de traiter toute la façade, des essais sur le mur permettent de vérifier la teinte.</p>',
                'sources' => [
                    [
                        'titre' => 'Fiche conseil façades F-01 : les couleurs (CAUE et UDAP de Vaucluse, 2022)',
                        'url' => 'https://www.culture.gouv.fr/Media/Regions/Drac-Paca/Files/Aides-demarches/Demarches-et-conseils-architecture-patrimoine/Fiches-conseil/udap-de-vaucluse/Fiche-conseil-Les-couleurs',
                    ],
                ],
            ],
            [
                'titre' => 'Mistral, soleil et crues : ce que subissent les façades',
                'html' => '<p>Le <strong>mistral</strong> est un vent de nord à nord-ouest, canalisé et accéléré dans la vallée du Rhône. Il peut dépasser 100 km/h en plaine et s\'accompagne en général d\'un temps sec et très ensoleillé.</p><p>Ce soleil compte dans le choix des couleurs. Selon la fiche du CAUE et de l\'UDAP de Vaucluse, les teintes dites froides, bleu et vert, absorbent fortement le rayonnement et réchauffent l\'air autour de la maison. Des teintes claires limitent cet échauffement, à condition de ne pas éblouir.</p><p>L\'eau est l\'autre contrainte du secteur. Le 22 septembre 1992, un violent orage a brutalement gonflé l\'<strong>Ouvèze</strong>, dont les flots ont déferlé sur la vallée et sur Vaison-la-Romaine. Une façade qui a pris l\'eau doit pouvoir sécher : c\'est l\'un des atouts des enduits à la chaux.</p>',
                'sources' => [
                    [
                        'titre' => 'Mistral (vent), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mistral_(vent)',
                    ],
                    [
                        'titre' => 'Fiche conseil façades F-01 : les couleurs (CAUE et UDAP de Vaucluse, 2022)',
                        'url' => 'https://www.culture.gouv.fr/Media/Regions/Drac-Paca/Files/Aides-demarches/Demarches-et-conseils-architecture-patrimoine/Fiches-conseil/udap-de-vaucluse/Fiche-conseil-Les-couleurs',
                    ],
                    [
                        'titre' => 'Inondations catastrophiques à Vaison-la-Romaine, INA Sudorama',
                        'url' => 'https://fresques.ina.fr/sudorama/fiche-media/00000000025/inondations-catastrophiques-a-vaison-la-romaine.html',
                    ],
                ],
            ],
            [
                'titre' => 'Un conseil gratuit avant vos travaux : le CAUE de Vaucluse',
                'html' => '<p>Le CAUE de Vaucluse met ses <strong>architectes conseillers à disposition gratuite des particuliers</strong>, lors de permanences dans les communes adhérentes du département. Le rendez-vous se prend auprès de la mairie. Le CAUE indique avoir tenu 2 000 permanences en 2025.</p><p>C\'est un bon réflexe avant de choisir une teinte ou un type d\'enduit, surtout dans un centre ancien. Pour les règles qui s\'appliquent à votre maison, la fiche du CAUE renvoie vers la mairie : la déclaration préalable ou le permis doit comporter des photos de l\'environnement proche et lointain.</p>',
                'sources' => [
                    [
                        'titre' => 'Le CAUE et les particuliers, CAUE de Vaucluse',
                        'url' => 'https://www.caue84.fr/le-conseil-darchitecture-durbanisme-et-de-lenvironnement-du-vaucluse/le-caue-et-les-particuliers/',
                    ],
                    [
                        'titre' => 'CAUE de Vaucluse, page d\'accueil',
                        'url' => 'https://www.caue84.fr',
                    ],
                    [
                        'titre' => 'Fiche conseil façades F-01 : les couleurs (CAUE et UDAP de Vaucluse, 2022)',
                        'url' => 'https://www.culture.gouv.fr/Media/Regions/Drac-Paca/Files/Aides-demarches/Demarches-et-conseils-architecture-patrimoine/Fiches-conseil/udap-de-vaucluse/Fiche-conseil-Les-couleurs',
                    ],
                ],
            ],
        ],
        'autres_communes' => [
            'Mornas',
            'Visan',
            'Uchaux',
            'Bédarrides',
            'Sarrians',
            'Entraigues-sur-la-Sorgue',
            'Pernes-les-Fontaines',
            'L\'Isle-sur-la-Sorgue',
        ],
        'maj' => '2026-12-14',
    ],
    'drome' => [
        'type' => 'departement',
        'nom' => 'Drôme',
        'dep' => '26',
        'lat' => 44.3634,
        'lng' => 4.6887,
        'meta_description' => 'Façadier en Drôme provençale : ravalement, enduits, nettoyage de façade et joints de pierre dans le Tricastin, le Nyonsais et à Montélimar. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre dans la Drôme provençale : Tricastin, Nyonsais, Montélimar et pays de Grignan. Ce tiers sud du département regarde déjà vers la Provence, par son climat comme par sa pierre. Voici ce qu\'il faut savoir avant de refaire une façade dans ce secteur.',
        'sections' => [
            [
                'titre' => 'Une pierre locale exploitée depuis l\'Antiquité',
                'html' => '<p>La Drôme provençale est une région naturelle qui couvre le sud du département ; le Tricastin et les Baronnies en font partie. Au-dessus de Saint-Restitut, des carrières sont ouvertes dans un banc de pierre d\'une vingtaine de mètres d\'épaisseur, la « <strong>pierre du midi</strong> ». Exploitées dès l\'époque romaine, elles ont surtout produit au XIXe siècle et jusqu\'en 1914. Leur pierre de taille est partie vers Lyon, Genève, Grenoble, Lausanne et Marseille.</p><p>Cette pierre se voit sur place : la <strong>cathédrale de Saint-Paul-Trois-Châteaux</strong> est construite en pierre locale. Le banc n\'est pas homogène : les carriers exploitaient des duretés et des grains différents selon l\'usage prévu.</p><p>Pour un ravalement, cela compte : une façade en pierre de taille ne se traite pas comme un mur de moellons enduit. Avant tout nettoyage ou reprise de joints, il faut identifier la pierre en place.</p>',
                'sources' => [
                    [
                        'titre' => 'Drôme provençale, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Dr%C3%B4me_proven%C3%A7ale',
                    ],
                    [
                        'titre' => 'Compte rendu de la journée aux carrières de Saint-Restitut, Maisons paysannes de France, délégation de la Drôme (2012)',
                        'url' => 'https://rhone-alpes.maisons-paysannes.org/wp-content/uploads/sites/22/2013/10/2012-10-13-sortie-St-Restitut.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Climat, vent et crues en Drôme provençale',
                'html' => '<p>Le Tricastin connaît un climat véritablement méditerranéen. Autour de Montélimar, la région climatique se caractérise par des vents forts et un très bon ensoleillement, de l\'ordre de 2 600 heures par an. Le <strong>mistral</strong>, vent de nord à nord-ouest canalisé dans la vallée du Rhône, souffle sec et dégage le ciel.</p><p>Les cours d\'eau sont l\'autre contrainte. À Montélimar, les principaux risques naturels sont les inondations du Rhône, dont la dernière crue de très grande ampleur date de 1856, et celles du <strong>Roubion</strong> et du <strong>Jabron</strong>. Les vallées du Lez et de l\'Eygues font aussi partie de la Drôme provençale.</p><p>Sur une façade, l\'humidité d\'une crue doit pouvoir repartir à travers le mur. Avant de refaire un enduit, il faut donc vérifier que le support est sain et sec.</p>',
                'sources' => [
                    [
                        'titre' => 'Drôme provençale, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Dr%C3%B4me_proven%C3%A7ale',
                    ],
                    [
                        'titre' => 'Montélimar, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mont%C3%A9limar',
                    ],
                    [
                        'titre' => 'Mistral (vent), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mistral_(vent)',
                    ],
                ],
            ],
            [
                'titre' => 'Un conseil gratuit avant vos travaux : le CAUE de la Drôme',
                'html' => '<p>Le CAUE de la Drôme propose aux particuliers un <strong>conseil architectural et paysager gratuit</strong>, assuré par un architecte-conseiller. Il aide à préciser votre projet, que vous souhaitiez rénover, agrandir ou construire. Ses avis restent consultatifs : il ne dessine pas les plans et ne contrôle pas le chantier.</p><p>Pour prendre rendez-vous, le site du CAUE demande de choisir la commune où se trouve votre projet. Montélimar, Nyons, Pierrelatte et Grignan figurent dans la liste. Pour l\'autorisation de travaux elle-même, adressez-vous au service urbanisme de votre mairie.</p>',
                'sources' => [
                    [
                        'titre' => 'Conseil aux particuliers, CAUE de la Drôme',
                        'url' => 'https://caue.dromenet.org/conseil-architectural-particuliers-conseil-aux-particuliers/',
                    ],
                ],
            ],
        ],
        'autres_communes' => [
            'Tulette',
            'Donzère',
            'Saint-Restitut',
            'La Garde-Adhémar',
            'Taulignan',
        ],
        'maj' => '2026-12-14',
    ],
    'gard' => [
        'type' => 'departement',
        'nom' => 'Gard',
        'dep' => '30',
        'lat' => 44.1622,
        'lng' => 4.6244,
        'meta_description' => 'Façadier dans le Gard rhodanien : ravalement, enduits à la chaux, nettoyage de façade et joints de pierre, de Pont-Saint-Esprit aux Angles. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre dans le Gard rhodanien : Bagnols-sur-Cèze, Pont-Saint-Esprit, Laudun, Roquemaure, Villeneuve-lès-Avignon et Les Angles. Plusieurs centres anciens du secteur sont protégés. Le Rhône et la Cèze y imposent aussi leurs crues.',
        'sections' => [
            [
                'titre' => 'Les façades des centres anciens du Gard',
                'html' => '<p>Selon les fiches conseil de la DRAC Occitanie et des CAUE, la plupart des façades des centres anciens sont enduites. En Occitanie, on y trouve le plus souvent des <strong>enduits à la chaux naturelle</strong>, posés sur des murs de moellons de pierre montés au mortier de chaux ou à la terre.</p><p>Ces enduits protègent le mur de la pluie tout en laissant passer la vapeur d\'eau. Les enduits à base de ciment industriel, rigides et imperméables, emprisonnent au contraire l\'humidité qui traverse naturellement les murs anciens ; à terme, la maçonnerie s\'abîme. La teinte et le grain d\'un enduit à la chaux varient selon la provenance du sable, de rivière ou de carrière.</p><p>Avant de tout décroûter, on vérifie si l\'enduit en place peut être nettoyé, réparé ou repris par endroits. Si une réfection complète s\'impose, on règle d\'abord les désordres de structure et d\'humidité du mur ou de la toiture. L\'enduit neuf est ensuite posé à la main en trois couches : gobetis d\'accroche, corps d\'enduit, puis finition qui donne la teinte. Des échantillons sur le mur permettent de valider la couleur avant de lancer toute la façade.</p>',
                'sources' => [
                    [
                        'titre' => 'Fiche conseil centre ancien n° 1 : les façades enduites (DRAC Occitanie et CAUE d\'Occitanie)',
                        'url' => 'https://culture.gouv.fr/Media/Medias-creation-rapide/1-Facades-enduites',
                    ],
                ],
            ],
            [
                'titre' => 'Sites patrimoniaux remarquables du Gard rhodanien',
                'html' => '<p>Le Gard compte de nombreux sites patrimoniaux remarquables (SPR). Dans notre secteur et à ses portes, la liste comprend <strong>Bagnols-sur-Cèze</strong>, <strong>Pont-Saint-Esprit</strong>, <strong>Villeneuve-lès-Avignon</strong>, <strong>Saint-Laurent-des-Arbres</strong> et <strong>Uzès</strong>.</p><p>Si votre maison se trouve dans le périmètre de l\'un de ces sites, tout projet qui modifie l\'extérieur du bâtiment passe par une demande d\'autorisation, à déposer en mairie. L\'architecte des Bâtiments de France doit donner son accord. En dehors de ces périmètres, un ravalement se déclare en général par une déclaration préalable. Pour connaître le régime qui vise votre adresse, interrogez le service urbanisme de votre commune.</p>',
                'sources' => [
                    [
                        'titre' => 'Gard : sites patrimoniaux remarquables, dix ans après, quel bilan ?, Objectif Gard (2026)',
                        'url' => 'https://www.objectifsud.fr/patrimoine/gard-sites-patrimoniaux-remarquables-dix-ans-apres-quel-bilan-163466.php',
                    ],
                    [
                        'titre' => 'Réaliser des travaux dans un site patrimonial remarquable, ministère de la Culture',
                        'url' => 'https://www.culture.gouv.fr/Thematiques/Monuments-Sites/Interventions-demarches/Realiser-des-travaux-dans-un-site-patrimonial-remarquable',
                    ],
                    [
                        'titre' => 'Fiche conseil centre ancien n° 1 : les façades enduites (DRAC Occitanie et CAUE d\'Occitanie)',
                        'url' => 'https://culture.gouv.fr/Media/Medias-creation-rapide/1-Facades-enduites',
                    ],
                ],
            ],
            [
                'titre' => 'Crues et mistral : les contraintes du secteur',
                'html' => '<p>Dans la nuit du 8 au 9 septembre 2002, un épisode méditerranéen a touché 90 % des communes du Gard. À <strong>Bagnols-sur-Cèze</strong>, la Cèze a atteint près de 12 mètres ; le repère de 2002 se trouve presque un mètre au-dessus de celui de 1958.</p><p>Le <strong>mistral</strong>, canalisé dans la vallée du Rhône, souffle de nord à nord-ouest, souvent sec et accompagné d\'un grand soleil. Sur une façade, l\'eau et le vent rappellent l\'intérêt d\'un enduit qui laisse respirer le mur.</p>',
                'sources' => [
                    [
                        'titre' => 'Inondations de 2002 : les sinistrés se souviennent, Objectif Gard (2022)',
                        'url' => 'https://www.objectifsud.fr/a-la-une/fait-du-jour-inondations-de-2002-les-sinistres-se-souviennent-50598.php',
                    ],
                    [
                        'titre' => 'Mistral (vent), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mistral_(vent)',
                    ],
                ],
            ],
            [
                'titre' => 'Un conseil gratuit avant vos travaux : le CAUE du Gard',
                'html' => '<p>Dans le cadre de sa mission de conseil aux particuliers, le CAUE du Gard propose des <strong>conseils gratuits</strong> avec ses architectes conseillers. Ils reçoivent sur rendez-vous, le jeudi après-midi, dans les locaux du CAUE à Nîmes. Un paysagiste conseiller peut aussi être consulté.</p>',
                'sources' => [
                    [
                        'titre' => 'Nos permanences de conseil gratuit, CAUE du Gard',
                        'url' => 'https://www.les-caue-occitanie.fr/gard/nos-permanences-de-conseil-gratuit',
                    ],
                ],
            ],
        ],
        'autres_communes' => [
            'Uzès',
            'Remoulins',
            'Rochefort-du-Gard',
            'Pujaut',
            'Saint-Laurent-des-Arbres',
            'Codolet',
        ],
        'maj' => '2026-12-14',
    ],
    'ardeche' => [
        'type' => 'departement',
        'nom' => 'Ardèche',
        'libelle' => 'sud Ardèche',
        'dep' => '07',
        'lat' => 44.3742,
        'lng' => 4.6117,
        'meta_description' => 'Façadier dans le sud Ardèche : ravalement, enduits, nettoyage de façade et joints de pierre autour de Bourg-Saint-Andéol et Viviers. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre dans le sud Ardèche, autour de Bourg-Saint-Andéol. Ce secteur longe la rive droite du Rhône. Ses centres anciens, comme ceux de Bourg-Saint-Andéol et de Viviers, sont riches en patrimoine.',
        'sections' => [
            [
                'titre' => 'Le bâti du sud Ardèche',
                'html' => '<p>L\'Ardèche, ancienne province du Vivarais, s\'étend le long de la rive droite du Rhône. L\'UDAP de l\'Ardèche y distingue six ensembles, dont la vallée du Rhône à l\'est et le <strong>plateau calcaire et karstique de l\'Ardèche méridionale</strong>. Le département compte 299 monuments historiques, et 127 communes sont concernées par au moins un espace protégé.</p><p>À <strong>Bourg-Saint-Andéol</strong>, face à Pierrelatte, le centre ancien conserve une série d\'hôtels particuliers des XVIIe, XVIIIe et XIXe siècles, le palais des évêques et l\'église Saint-Andéol, dont le gros œuvre fut terminé en 858. Le bas-relief de Mithra, du IIIe siècle, est sculpté dans le rocher du vallon de Tourne.</p><p>Plus au nord, <strong>Viviers</strong> est un site patrimonial remarquable, ancien secteur sauvegardé ; sa cathédrale Saint-Vincent est un monument historique appartenant à l\'État. Dans un SPR, les travaux qui touchent aux parties extérieures d\'un immeuble demandent l\'accord de l\'architecte des Bâtiments de France. Le service urbanisme de votre mairie vous dira si votre maison est concernée.</p>',
                'sources' => [
                    [
                        'titre' => 'Fiche profil de l\'UDAP de l\'Ardèche, DRAC Auvergne-Rhône-Alpes',
                        'url' => 'https://www.culture.gouv.fr/Media/medias-creation-rapide/fiche-pratique-udap-de-l-ardeche-04.07.2024.pdf',
                    ],
                    [
                        'titre' => 'Bourg-Saint-Andéol, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Bourg-Saint-And%C3%A9ol',
                    ],
                    [
                        'titre' => 'Réaliser des travaux dans un site patrimonial remarquable, ministère de la Culture',
                        'url' => 'https://www.culture.gouv.fr/Thematiques/Monuments-Sites/Interventions-demarches/Realiser-des-travaux-dans-un-site-patrimonial-remarquable',
                    ],
                ],
            ],
            [
                'titre' => 'Crues, séisme et vent : les risques du secteur',
                'html' => '<p>L\'<strong>Ardèche</strong> est une rivière au régime cévenol. Ses crues violentes, les « coups de l\'Ardèche », surviennent au printemps et à l\'automne ; celles de 1827, 1890 et 1924 ont pu atteindre 7 800 m³/s. À Saint-Martin-d\'Ardèche, la station de mesure a enregistré un débit instantané maximal de 4 500 m³/s. L\'Ardèche rejoint le Rhône à Saint-Just-d\'Ardèche.</p><p>À Bourg-Saint-Andéol, Géorisques recense de nombreux arrêtés de catastrophe naturelle pour inondations et coulées de boue depuis 1982, des arrêtés pour sécheresse et un arrêté pour la secousse sismique du 11 novembre 2019. Ce jour-là, le séisme du Teil, d\'une magnitude proche de 5, a causé des dégâts importants malgré sa force modérée. La commune connaît aussi des vents forts.</p><p>Une fissure apparue après un séisme ou une sécheresse se diagnostique avant tout ravalement : on traite sa cause, puis on reprend l\'enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'Ardèche (rivière), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Ard%C3%A8che_(rivi%C3%A8re)',
                    ],
                    [
                        'titre' => 'Risques de la commune (Bourg-Saint-Andéol), Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=07042',
                    ],
                    [
                        'titre' => 'Le Teil earthquake provides new insights on seismic risk in France and Western Europe, CNRS',
                        'url' => 'https://www.cnrs.fr/en/le-teil-earthquake-provides-new-insights-seismic-risk-france-and-western-europe',
                    ],
                    [
                        'titre' => 'Bourg-Saint-Andéol, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Bourg-Saint-And%C3%A9ol',
                    ],
                ],
            ],
            [
                'titre' => 'Un conseil gratuit avant vos travaux : le CAUE de l\'Ardèche',
                'html' => '<p>Le CAUE de l\'Ardèche conseille les particuliers qui ont un projet de construction, d\'agrandissement ou de <strong>rénovation</strong>, quel que soit le bâtiment. Cette mission est <strong>gratuite</strong>. Un architecte conseiller vous reçoit lors de permanences, uniquement sur rendez-vous, par téléphone ou par formulaire en ligne. Le CAUE illustre cette mission par la rénovation d\'une maison ancienne : un bon moment pour poser vos questions sur les matériaux et l\'aspect de la façade, avant de déposer votre demande en mairie.</p>',
                'sources' => [
                    [
                        'titre' => 'Conseils en architecture pour les particuliers, CAUE de l\'Ardèche',
                        'url' => 'https://caue07.fr/particuliers-presentation/',
                    ],
                ],
            ],
        ],
        'autres_communes' => [
            'Saint-Just-d\'Ardèche',
            'Saint-Marcel-d\'Ardèche',
            'Saint-Martin-d\'Ardèche',
            'Viviers',
        ],
        'maj' => '2026-12-14',
    ],
    'orange' => [
        'type' => 'commune',
        'nom' => 'Orange',
        'dep' => '84',
        'cp' => '84100',
        'lat' => 44.1264,
        'lng' => 4.8031,
        'meta_description' => 'Ravalement de façade à Orange : enduits à la chaux, joints de pierre et nettoyage, en accord avec le PVAP du centre ancien. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Orange. La ville garde un centre ancien dense, bâti sur la trame de la cité romaine, autour du théâtre antique et de l\'arc. Son centre historique fait partie d\'un site patrimonial remarquable, dont le règlement encadre précisément les façades.',
        'sections' => [
            [
                'titre' => 'Le bâti à Orange',
                'html' => '<p>Le centre-ville d\'Orange présente un parcellaire étroit et dense, de type médiéval, posé sur la trame de la ville romaine. Le théâtre antique et l\'arc de triomphe sont inscrits au patrimoine mondial de l\'UNESCO depuis 1981.</p><p>Le règlement patrimonial de la ville distingue plusieurs familles de bâtiments : les hôtels particuliers du centre ancien, les anciens édifices religieux réutilisés ou divisés, les immeubles de rapport qui abritent parfois des vestiges romains et médiévaux, et les immeubles de la seconde moitié du XIXe siècle, construits lors de la percée de la rue et de la place de la République.</p><p>Sur ces façades, le ravalement touche des murs anciens en pierre ou en brique, souvent enduits, et des décors à garder : chaînages d\'angle, corniches, encadrements de fenêtres, liserés, faux décors peints. Quand on retire un vieil enduit, il arrive de découvrir d\'anciennes baies. Le règlement demande alors de les signaler à l\'Architecte des Bâtiments de France.</p>',
                'sources' => [
                    [
                        'titre' => 'Orange (Vaucluse), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Orange_(Vaucluse)',
                    ],
                    [
                        'titre' => 'Règlement du PVAP d\'Orange (ville d\'Orange)',
                        'url' => 'https://www.ville-orange.fr/wp-content/uploads/2026/12/I.C.-Reglement-du-PVAP.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Orange ?',
                'html' => '<p>Orange compte de nombreux monuments historiques, dont l\'arc antique, classé en 1840, et le beffroi de l\'hôtel de ville, classé en 1907. Le périmètre du site patrimonial remarquable (SPR) a été approuvé par le ministre de la Culture le 15 mars 2023. Son règlement, le Plan de valorisation de l\'architecture et du patrimoine (PVAP), a été adopté par le conseil municipal le 7 septembre 2026. Il engage la commune comme l\'Architecte des Bâtiments de France.</p><p>Dans le centre historique, pour les immeubles dont les extérieurs sont protégés, le PVAP prévoit notamment :</p><ul><li>des enduits à la chaux naturelle sur les murs traditionnels en pierre et en brique, sans mortier de ciment ;</li><li>des joints de pierre de taille à la chaux et au sable, dressés à fleur de parement, ni en creux ni en saillie ;</li><li>une teinte donnée par un badigeon de chaux ; sans trace ancienne, elle va du beige nuancé de gris aux ocres clairs, en référence au nuancier de la commune ;</li><li>une façade traitée en entier, de la rive du toit au rez-de-chaussée, et non par morceaux.</li></ul><p>En secteur protégé, même un ravalement à l\'identique demande une déclaration préalable. Le service urbanisme de la mairie d\'Orange vous dira si votre adresse est dans le SPR et quelles règles s\'y appliquent.</p>',
                'sources' => [
                    [
                        'titre' => 'Orange (Vaucluse), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Orange_(Vaucluse)',
                    ],
                    [
                        'titre' => 'Arc antique d\'Orange, notice PA00082097 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00082097',
                    ],
                    [
                        'titre' => 'Hôtel de ville d\'Orange, notice PA00082105 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00082105',
                    ],
                    [
                        'titre' => 'Architecture et patrimoine : SPR et PVAP (ville d\'Orange)',
                        'url' => 'https://www.ville-orange.fr/architecture-et-patrimoine/',
                    ],
                    [
                        'titre' => 'Règlement du PVAP d\'Orange (ville d\'Orange)',
                        'url' => 'https://www.ville-orange.fr/wp-content/uploads/2026/12/I.C.-Reglement-du-PVAP.pdf',
                    ],
                    [
                        'titre' => 'Ravaler ou repeindre une façade : quelle autorisation ? (Service-Public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Nuancier et architecte-conseil à Orange',
                'html' => '<p>L\'architecte du CAUE a réalisé pour Orange une palette de couleurs validée par l\'Architecte des Bâtiments de France. Elle propose des nuances pour les enduits et pour les menuiseries en bois.</p><p>Cette architecte tient deux permanences par mois pour les habitants : l\'une dans les bureaux du service urbanisme, à l\'hôtel de ville, l\'autre à distance. Les rendez-vous se prennent auprès du service urbanisme : contactez-le avant de lancer votre projet.</p>',
                'sources' => [
                    [
                        'titre' => 'Enseignes, publicité et façades (ville d\'Orange)',
                        'url' => 'https://www.ville-orange.fr/reglement-local-de-publicite/',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Orange',
                'html' => '<p>La définition courante d\'un jour de mistral à Orange est un vent de secteur nord, entre 320° et 030°, avec des rafales de plus de 32 nœuds. Ce vent sec dégage le ciel et assèche l\'air. Un enduit à la chaux doit sécher lentement : un jour de fort mistral se prête mal à sa pose.</p><p>La commune est aussi exposée aux crues. Deux plans de prévention du risque d\'inondation s\'y appliquent : celui du bassin de l\'Aygues, de la Meyne et du Rieu, et celui du Rhône. En 1924, l\'eau est montée à 1,50 m dans le centre-ville. Si votre maison est en zone inondable, le règlement du PPRI peut fixer des règles pour les travaux.</p>',
                'sources' => [
                    [
                        'titre' => 'Mistral (vent), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mistral_(vent)',
                    ],
                    [
                        'titre' => 'Plan de prévention des risques d\'inondation (ville d\'Orange)',
                        'url' => 'https://www.ville-orange.fr/plan-de-prevention-des-risques-dinondation/',
                    ],
                    [
                        'titre' => 'Orange (Vaucluse), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Orange_(Vaucluse)',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'bollene' => [
        'type' => 'commune',
        'nom' => 'Bollène',
        'dep' => '84',
        'cp' => '84500',
        'lat' => 44.2885,
        'lng' => 4.751,
        'meta_description' => 'Façadier à Bollène : ravalement, enduits, nettoyage de façade et joints de pierre, de la vieille ville aux quartiers de la plaine. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Bollène. La vieille ville est perchée sur un plateau de grès et garde des hôtels particuliers des XVIIe et XVIIIe siècles. Le reste de la commune s\'étend dans une plaine traversée par le Lez.',
        'sections' => [
            [
                'titre' => 'Le bâti à Bollène',
                'html' => '<p>La cité, c\'est-à-dire la vieille ville, occupe l\'extrémité nord d\'un plateau gréseux. La première agglomération était un oppidum : c\'est aujourd\'hui la ville haute. La ville basse s\'étend sur une plaine limoneuse posée sur une épaisse couche d\'argile.</p><p>La vieille ville est parsemée d\'hôtels particuliers des XVIIe et XVIIIe siècles, de placettes et de portes monumentales. La Maison cardinale se distingue par sa toiture en lauzes, des pierres plates. Au Barry, les habitations troglodytes sont creusées dans le safre, une molasse sableuse.</p><p>Ces pierres tendres demandent des produits et des gestes adaptés. Un nettoyage trop agressif ou un enduit trop dur et étanche peut abîmer un parement ancien.</p>',
                'sources' => [
                    [
                        'titre' => 'Bollène, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Boll%C3%A8ne',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Bollène ?',
                'html' => '<p>Bollène compte notamment ces monuments historiques :</p><ul><li>l\'église Saint-Martin (la collégiale), du XIIe siècle, classée en 1909 ;</li><li>la Maison cardinale, Petite-Rue-de-la-Tour, du XIVe siècle, classée en totalité en 2016 ;</li><li>l\'hôtel de Faucher, rue du Peuple, dont les façades sur rue et sur cour et les toitures sont inscrites depuis 1970 ;</li><li>les restes du fort de Barry, inscrits en 1927.</li></ul><p>Si votre maison est dans les abords de l\'un de ces édifices, la loi la place en secteur protégé : même un ravalement sans changement d\'aspect passe alors par une déclaration préalable. Ailleurs, la déclaration reste nécessaire dès que la couleur ou les matériaux changent ; un ravalement à l\'identique en est dispensé, sauf si le conseil municipal a décidé de soumettre les ravalements à déclaration préalable. Le PLU de Bollène et les pièces de sa modification n°3 sont en ligne sur le site de la ville, qui renvoie aussi au Géoportail de l\'urbanisme. Le service urbanisme de la mairie vous confirmera ce qui s\'applique à votre adresse.</p>',
                'sources' => [
                    [
                        'titre' => 'Église Saint-Martin, notice PA00081971 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00081971',
                    ],
                    [
                        'titre' => 'Maison cardinale, notice PA00081978 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00081978',
                    ],
                    [
                        'titre' => 'Hôtel de Faucher, notice PA00081976 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00081976',
                    ],
                    [
                        'titre' => 'Fort de Barry, notice PA00081973 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00081973',
                    ],
                    [
                        'titre' => 'Habitat et urbanisme : PLU (ville de Bollène)',
                        'url' => 'https://ville-bollene.fr/fr/habitat-et-urbanisme',
                    ],
                    [
                        'titre' => 'Ravaler ou repeindre une façade : quelle autorisation ? (Service-Public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Aides locales à Bollène',
                'html' => '<p>Le centre-ville de Bollène fait l\'objet d\'une Opération programmée d\'amélioration de l\'habitat en rénovation urbaine (OPAH-RU) de 2025 à 2030. Son périmètre couvre le centre ancien, ses boulevards circulaires et plusieurs avenues qui y mènent. La présentation publique de décembre 2025 annonce 1,9 million d\'euros d\'aides aux travaux réservées sur cinq ans.</p><p>Le dispositif s\'adresse d\'abord aux propriétaires occupants, sous conditions de ressources, mais aussi aux propriétaires bailleurs. Il finance surtout la rénovation énergétique, l\'adaptation du logement et la sortie de situations de forte dégradation. L\'opérateur Urbanis, choisi par la ville, conseille gratuitement les propriétaires : demandez-lui si votre façade peut en bénéficier.</p>',
                'sources' => [
                    [
                        'titre' => 'L\'OPAH-RU (ville de Bollène)',
                        'url' => 'https://ville-bollene.fr/fr/habitat-et-urbanisme',
                    ],
                    [
                        'titre' => 'OPAH centre-ville de Bollène, réunion publique de décembre 2025 (ville de Bollène)',
                        'url' => 'https://ville-bollene.fr/uploads/filemanager/main/habitat-et-urbanisme/opah/operation_programmee_damelioration_de_lhabitat_centre-ville_de_bollene.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et crues à Bollène',
                'html' => '<p>Le Lez est un torrent méditerranéen : souvent presque à sec, il peut gonfler très vite après un orage. On a retenu ses grandes crues de 1662, 1745, 1951 et 1993. Le niveau atteint en 1993 est marqué sur une porte de ville, le long du Lez. Deux plans de prévention du risque d\'inondation couvrent la commune, l\'un pour le Lez, l\'autre pour le Rhône. Après une crue, un mur ancien doit sécher à cœur avant de recevoir un nouvel enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'Bollène, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Boll%C3%A8ne',
                    ],
                    [
                        'titre' => 'PPRi du Rhône, Bollène (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130066',
                    ],
                    [
                        'titre' => 'PPRi du bassin du Lez, Bollène (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130002',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'valreas' => [
        'type' => 'commune',
        'nom' => 'Valréas',
        'dep' => '84',
        'cp' => '84600',
        'lat' => 44.379,
        'lng' => 4.9973,
        'meta_description' => 'Ravalement, enduits, nettoyage de façade et joints de pierre à Valréas, dans l\'Enclave des papes et son site patrimonial remarquable. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Valréas. Avec Grillon, Richerenches et Visan, la ville forme l\'Enclave des papes, un morceau de Vaucluse entouré par la Drôme. Sa vieille ville occupe une petite colline au bord de la Coronne, ceinturée de cours tracés à l\'emplacement des anciens remparts.',
        'sections' => [
            [
                'titre' => 'Le bâti à Valréas',
                'html' => '<p>Le centre ancien s\'est construit à l\'intérieur d\'une enceinte du XIVe siècle, percée de cinq portes, qui suivait les actuels cours Tivoli, Saint-Antoine, Victor-Hugo et Jean-Jaurès. Au XIXe siècle, ces remparts ont été démolis ou intégrés aux maisons qui bordent aujourd\'hui les cours. Il en reste la tour de Tivoli et un fragment de rempart.</p><p>Dans les ruelles, on trouve des hôtels particuliers des XVIe, XVIIe et XVIIIe siècles. Certaines façades sont protégées en tout ou partie : la façade sur rue de l\'hôtel d\'Inguimbert, Grande-Rue, est classée ; au 13 rue de l\'Hôtel-de-Ville, la porte, ainsi que la fenêtre et le balcon qui la surmontent, sont inscrits ; les façades et toitures du Café de la Paix, dont le décor date de 1904 à 1906, le sont aussi.</p><p>Un ravalement à Valréas se prépare donc adresse par adresse : maison serrée du centre, immeuble du XIXe siècle sur les cours ou maison plus récente hors des anciens murs. Si votre façade porte un élément protégé, signalez-le dès la demande de devis.</p>',
                'sources' => [
                    [
                        'titre' => 'Valréas, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Valr%C3%A9as',
                    ],
                    [
                        'titre' => 'Hôtel d\'Inguimbert, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082195',
                    ],
                    [
                        'titre' => 'Immeuble, 13 rue de l\'Hôtel-de-Ville, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082197',
                    ],
                    [
                        'titre' => 'Café de la Paix, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082191',
                    ],
                    [
                        'titre' => 'Tour de Tivoli, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082199',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Valréas ?',
                'html' => '<p>Cela dépend de l\'adresse. Par un arrêté du 22 septembre 2026, Valréas est dotée d\'un <strong>site patrimonial remarquable</strong> qui couvre le centre médiéval et les anciens faubourgs. Dans ce périmètre, les travaux qui modifient l\'état des parties extérieures d\'un immeuble sont soumis à une autorisation préalable, avec l\'accord de l\'Architecte des Bâtiments de France.</p><p>La ville compte aussi plusieurs monuments historiques : l\'église Notre-Dame-de-Nazareth (classée en 1862), l\'ancien hôtel de Simiane qui abrite l\'hôtel de ville (classé en 1913), la chapelle des Pénitents blancs, l\'ancien couvent des Cordeliers et la tour de Tivoli. Dans les abords d\'un monument historique, un changement d\'aspect extérieur demande lui aussi l\'accord de l\'Architecte des Bâtiments de France.</p><p>Hors secteur protégé, un ravalement à l\'identique (même couleur, mêmes matériaux) est dispensé de formalité, sauf si le conseil municipal a décidé de soumettre les ravalements à déclaration préalable. Un changement de teinte ou de matériau passe, lui, par une déclaration préalable. Le PLU de Valréas est publié sur le Géoportail de l\'urbanisme. Avant de lancer les travaux, faites confirmer la règle applicable à votre façade par le service urbanisme de la mairie.</p>',
                'sources' => [
                    [
                        'titre' => 'Arrêté du 22 septembre 2026 portant classement du site patrimonial remarquable de Valréas (AIDA, Ineris)',
                        'url' => 'https://aida.ineris.fr/reglementation/arrete-220926-portant-classement-site-patrimonial-remarquable-valreas-vaucluse',
                    ],
                    [
                        'titre' => 'Réaliser des travaux dans un site patrimonial remarquable, ministère de la Culture',
                        'url' => 'https://www.culture.gouv.fr/fr/Thematiques/Monuments-Sites/Interventions-demarches/Travaux-sur-un-objet-un-immeuble-un-espace/Realiser-des-travaux-dans-un-site-patrimonial-remarquable',
                    ],
                    [
                        'titre' => 'Église Notre-Dame-de-Nazareth, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082194',
                    ],
                    [
                        'titre' => 'Hôtel de Simiane, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082196',
                    ],
                    [
                        'titre' => 'Chapelle des Pénitents blancs, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082192',
                    ],
                    [
                        'titre' => 'Ancien couvent des Cordeliers, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082193',
                    ],
                    [
                        'titre' => 'Réaliser des travaux en abords d\'un monument historique, ministère de la Culture',
                        'url' => 'https://www.culture.gouv.fr/fr/Thematiques/Monuments-Sites/Interventions-demarches/Travaux-sur-un-objet-un-immeuble-un-espace/Realiser-des-travaux-en-abords-d-un-monument-historique',
                    ],
                    [
                        'titre' => 'Repeindre ou ravaler sa façade : quelle autorisation ? (service-public.gouv.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                    [
                        'titre' => 'PLU de Valréas, Géoportail de l\'urbanisme',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/60ae3dbbb88e7b73a0476d2bc139129a',
                    ],
                ],
            ],
            [
                'titre' => 'La Coronne, les crues et l\'humidité des murs à Valréas',
                'html' => '<p>La Coronne, affluent du Lez, traverse la commune. Dans son avis de 2022 sur le PLU, l\'Autorité environnementale relève un risque d\'inondation notable dans la plaine alluviale de la Coronne et dans le lit des torrents affluents, parfois aggravé par le ruissellement. Valréas est couverte par le plan de prévention des risques d\'inondation du bassin versant du Lez, approuvé le 13 décembre 2006.</p><p>Pour une façade, l\'enjeu se situe surtout en pied de mur. La DRAC Auvergne-Rhône-Alpes rappelle que la chaux laisse la maçonnerie respirer et véhiculer l\'eau, et que les enduits prêts à l\'emploi chargés en ciment sont préjudiciables aux maçonneries traditionnelles. Sur un mur ancien exposé à l\'humidité, c\'est un critère de choix important.</p>',
                'sources' => [
                    [
                        'titre' => 'Avis de la MRAe PACA du 19 mai 2022 sur le PLU de Valréas',
                        'url' => 'https://www.mrae.developpement-durable.gouv.fr/IMG/pdf/2022apaca23.pdf',
                    ],
                    [
                        'titre' => 'Fiche conseil n°8 : les enduits à la chaux, DRAC Auvergne-Rhône-Alpes',
                        'url' => 'https://www.culture.gouv.fr/Media/medias-creation-rapide/Fiche-n-8-Les-enduits-a-la-chaux',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'vaison-la-romaine' => [
        'type' => 'commune',
        'nom' => 'Vaison-la-Romaine',
        'dep' => '84',
        'cp' => '84110',
        'lat' => 44.2395,
        'lng' => 5.0586,
        'meta_description' => 'Ravalement de façade à Vaison-la-Romaine : enduits ton sable, joints de pierre et nettoyage, de la Haute-Ville aux quartiers récents. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Vaison-la-Romaine. L\'Ouvèze y sépare la Haute-Ville médiévale de la ville moderne, bâtie sur la cité gallo-romaine. Monuments antiques, sites inscrits et crues de la rivière pèsent directement sur la manière de traiter une façade.',
        'sections' => [
            [
                'titre' => 'Le bâti à Vaison-la-Romaine',
                'html' => '<p>La Haute-Ville s\'est formée au XIIIe siècle sur le rocher de la rive gauche de l\'Ouvèze. En face, la ville actuelle recouvre la cité gallo-romaine, dont 15 hectares sont dégagés.</p><p>Le règlement du PLU, issu d\'une révision générale, distingue les murs selon leur construction :</p><ul><li>les façades en petit moellon et plâtre doivent être enduites et retrouver l\'aspect et la couleur du revêtement traditionnel ;</li><li>les façades et éléments en pierre de taille à l\'origine restent apparents, avec des joints de la même tonalité que la pierre et jamais en saillie ;</li><li>les murs composites, faits de tout-venant avec des pierres de structure, reçoivent un enduit qui cache les queues des blocs d\'encadrement.</li></ul>',
                'sources' => [
                    [
                        'titre' => 'Vaison-la-Romaine (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Vaison-la-Romaine',
                    ],
                    [
                        'titre' => 'PLU de Vaison-la-Romaine, règlement (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/c5deb255cfaa99a518396ebf87263c34',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Vaison-la-Romaine ?',
                'html' => '<p>La base Mérimée recense quatorze monuments historiques à Vaison. Parmi eux : le pont romain, l\'ancienne cathédrale et son cloître, et la chapelle Saint-Quenin (classés en 1840), le théâtre romain (1862), la tour de l\'Horloge (1914), les ruines du château avec le rocher qui les porte (1920) et l\'ancienne église de la Haute-Ville (1994). Le PLU cite aussi trois sites inscrits : « Ville et Quartier Marody », « Haut Comtat » et « Haute Ville ».</p><p>Dans ces périmètres, le PLU demande des couleurs accordées à l\'époque de l\'édifice et aux façades voisines :</p><ul><li><strong>tons sable</strong>, beige moyen à foncé, selon la palette disponible en mairie ;</li><li>blanc, gris et teintes trop claires (blanc cassé, pierre claire, beige clair) exclus.</li></ul><p>Dans un secteur protégé, même un ravalement à l\'identique demande une déclaration préalable, et l\'architecte des Bâtiments de France examine le projet. Ailleurs, c\'est aussi le cas si le conseil municipal a décidé de soumettre les ravalements à déclaration préalable. La mairie de Vaison tient la palette de couleurs à votre disposition et vous précisera les règles de votre rue.</p>',
                'sources' => [
                    [
                        'titre' => 'Pont romain (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082186',
                    ],
                    [
                        'titre' => 'Théâtre romain (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082188',
                    ],
                    [
                        'titre' => 'Tour de l\'Horloge (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082190',
                    ],
                    [
                        'titre' => 'Ancienne église de la Haute-Ville (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082183',
                    ],
                    [
                        'titre' => 'Ancienne cathédrale et cloître (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082179',
                    ],
                    [
                        'titre' => 'Chapelle de Saint-Quenin (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082181',
                    ],
                    [
                        'titre' => 'Château (ruines) et rocher qui les porte (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082182',
                    ],
                    [
                        'titre' => 'Liste des monuments historiques de Vaucluse (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Liste_des_monuments_historiques_de_Vaucluse',
                    ],
                    [
                        'titre' => 'PLU de Vaison-la-Romaine, règlement (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/c5deb255cfaa99a518396ebf87263c34',
                    ],
                    [
                        'titre' => 'Mes travaux en site protégé : foire aux questions (ministère de la Culture)',
                        'url' => 'https://www.culture.gouv.fr/catalogue-des-demarches-et-subventions/mes-travaux-en-site-protege/foire-aux-questions',
                    ],
                    [
                        'titre' => 'Quelle autorisation d\'urbanisme pour un ravalement de façade ? (service-public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition',
                'html' => '<p>L\'Ouvèze est connue pour ses crues violentes. Celle du 22 septembre 1992 a fait l\'objet d\'un arrêté de catastrophe naturelle ; le pont romain y a résisté. Le plan de prévention du risque inondation du bassin de l\'Ouvèze a été approuvé le 30 avril 2009.</p><p>Le document communal sur les risques majeurs décrit aussi des inondations torrentielles, dues aux vallats qui traversent la ville (Rouvilier, Pommerol, Saumelongue, Tulisse). Il liste des <strong>repères de crue fixés sur des façades</strong>, par exemple au 2 place Théodore-Aubanel, au 7 Grand-Rue ou sur l\'école Jules-Ferry. Si votre façade en porte un, veillez à le préserver pendant les travaux.</p><p>Géorisques recense enfin quatre arrêtés pour la sécheresse (2012, 2017, 2019 et 2022), source possible de fissures sur les murs.</p>',
                'sources' => [
                    [
                        'titre' => 'DICRIM de Vaison-la-Romaine (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/DICRIM/84137',
                    ],
                    [
                        'titre' => 'PPRI du bassin versant de l\'Ouvèze, Vaison-la-Romaine (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130057',
                    ],
                    [
                        'titre' => 'Risques à Vaison-la-Romaine : arrêtés de catastrophe naturelle (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84137',
                    ],
                    [
                        'titre' => 'Vaison-la-Romaine (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Vaison-la-Romaine',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'carpentras' => [
        'type' => 'commune',
        'nom' => 'Carpentras',
        'dep' => '84',
        'cp' => '84200',
        'lat' => 44.0629,
        'lng' => 5.0584,
        'meta_description' => 'Ravalement de façade à Carpentras : enduits à la chaux, nettoyage et joints de pierre selon les règles du site patrimonial remarquable. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Carpentras. Le centre ancien occupe un plateau qui domine l\'Auzon, et de son enceinte du XIVe siècle il ne reste que la porte d\'Orange. Ses façades de pierre de taille et de moellons enduits relèvent d\'un site patrimonial remarquable, avec des règles précises sur les enduits et les couleurs.',
        'sections' => [
            [
                'titre' => 'Le bâti à Carpentras',
                'html' => '<p>Le règlement du site patrimonial remarquable décrit un centre ancien homogène, riche en hôtels particuliers du XVe au XVIIIe siècle. Autour, les faubourgs mêlent maisons de ville, maisons bourgeoises avec jardin et petits immeubles construits entre le XVIIIe siècle et les années 1930.</p><p>Les façades y sont <strong>en pierre de taille ou en moellons hourdés et enduits, surtout à la chaux</strong>. On rencontre aussi des enduits en terre et au plâtre. Pour un ravalement, cela se traduit ainsi :</p><ul><li>pierre de taille : nettoyage doux (brossage, eau à basse pression, gommage) et joints au mortier de chaux naturelle ou au plâtre, proches de la teinte de la pierre ;</li><li>moellons : enduit couvrant à la chaux naturelle ou au plâtre, fini frotassé fin ou lissé à la truelle ;</li><li>murs anciens : pas d\'enduit ni de peinture à base de résine, qui empêchent la vapeur d\'eau de sortir du mur.</li></ul>',
                'sources' => [
                    [
                        'titre' => 'Règlement de l\'AVAP du site patrimonial remarquable de Carpentras (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/267c0c8b116e88db50bfc308ec9f14a9',
                    ],
                    [
                        'titre' => 'Carpentras (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Carpentras',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Carpentras ?',
                'html' => '<p>Le centre et ses faubourgs forment un <strong>site patrimonial remarquable (SPR)</strong>. Le conseil municipal a approuvé le 8 juillet 2025 l\'aire de mise en valeur de l\'architecture et du patrimoine (AVAP) qui le gère, à la place de l\'ancienne ZPPAUP. Le PLU révisé date du 26 mai 2025.</p><p>La ville compte aussi de nombreux monuments historiques : l\'ancienne cathédrale Saint-Siffrein et l\'arc romain (classés en 1840), l\'Hôtel-Dieu et l\'ancien palais épiscopal (1862), la porte d\'Orange (1896), la synagogue (1924) ou le beffroi (1987).</p><p>Pour les couleurs, l\'AVAP interdit le blanc, le blanc cassé et le gris. Elle demande un badigeon de chaux, un enduit de chaux teinté par les sables locaux, ou une peinture au silicate si l\'enduit contient du ciment. Les enduits prêts à l\'emploi teintés dans la masse sont exclus.</p><p>Changer la couleur ou les matériaux d\'une façade suppose une déclaration préalable ; en secteur protégé, elle est due même pour un entretien à l\'identique, et ailleurs aussi si le conseil municipal a décidé de soumettre les ravalements à déclaration préalable. Le service urbanisme de la mairie, le Pôle Aménagement, Urbanisme et Requalification urbaine (PAURU), confirme les règles applicables à votre immeuble.</p>',
                'sources' => [
                    [
                        'titre' => 'Délibération du 8 juillet 2025 et règlement de l\'AVAP (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/267c0c8b116e88db50bfc308ec9f14a9',
                    ],
                    [
                        'titre' => 'Église Saint-Siffrein, ancienne cathédrale (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082003',
                    ],
                    [
                        'titre' => 'Porte d\'Orange (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082012',
                    ],
                    [
                        'titre' => 'Synagogue (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082014',
                    ],
                    [
                        'titre' => 'Beffroi (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00081997',
                    ],
                    [
                        'titre' => 'Arc romain dans l\'enceinte du Palais de Justice (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00081996',
                    ],
                    [
                        'titre' => 'Hôtel-Dieu (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082006',
                    ],
                    [
                        'titre' => 'Ancien palais épiscopal (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082011',
                    ],
                    [
                        'titre' => 'Liste des monuments historiques de Carpentras (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Liste_des_monuments_historiques_de_Carpentras',
                    ],
                    [
                        'titre' => 'Quelle autorisation d\'urbanisme pour un ravalement de façade ? (service-public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Aides locales : l\'opération Ravalement de façades',
                'html' => '<p>La Ville a mené une <strong>opération d\'aide au ravalement de façades sur 2024-2026</strong> dans le centre ancien intra-muros, délimité par l\'avenue Jean-Jaurès et les boulevards Alfred-Rogier, du Nord, Maréchal-Leclerc, Gambetta et Albin-Durand. Avant de lancer vos travaux, demandez au service urbanisme de la mairie (PAURU) si elle est reconduite.</p><p>Son règlement visait les immeubles de plus de 15 ans, pour des façades visibles d\'une rue ou d\'un espace public, traitées du sol au toit. Le dossier devait être déposé avant les travaux, une fois la déclaration préalable acceptée et après la visite de l\'architecte conseil.</p><p>Avec ou sans aide, l\'<strong>AVAP s\'applique</strong> à ces travaux : badigeon ou enduit à la chaux, finition frotassée fine ou lissée.</p>',
                'sources' => [
                    [
                        'titre' => 'Opération Ravalement de façades 2024-2026 : règlement (Ville de Carpentras)',
                        'url' => 'https://www.carpentras.fr/fileadmin/mediatheque/carpentras/pdf/formulaires-demarches/Urbanisme/ZPPAUP/Nouveau_reglement.pdf',
                    ],
                    [
                        'titre' => 'Opération ravalement de façades : document de synthèse (Ville de Carpentras)',
                        'url' => 'https://www.carpentras.fr/fileadmin/mediatheque/carpentras/pdf/formulaires-demarches/Urbanisme/ZPPAUP/Document_guide_de_synthese.pdf',
                    ],
                    [
                        'titre' => 'Règlement de l\'AVAP du site patrimonial remarquable de Carpentras (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/267c0c8b116e88db50bfc308ec9f14a9',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition',
                'html' => '<p>L\'Auzon passe au pied de la colline du centre historique. La commune est couverte par le plan de prévention du risque inondation du Sud-Ouest du mont Ventoux. Géorisques recense 13 arrêtés de catastrophe naturelle pour inondations et coulées de boue, dont ceux de septembre 1992, septembre 2002 et décembre 2003.</p><p>Quatre arrêtés visent aussi la sécheresse (2017, 2020, 2022 et 2024). Le retrait-gonflement des argiles se manifeste surtout par des <strong>fissures en façade, souvent obliques</strong> : mieux vaut en chercher la cause avant de refaire un enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'PPRI Sud-Ouest du mont Ventoux, Carpentras (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130015',
                    ],
                    [
                        'titre' => 'Risques à Carpentras : arrêtés de catastrophe naturelle (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84031',
                    ],
                    [
                        'titre' => 'Retrait-gonflement des argiles (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/risques/retrait-gonflement-des-argiles',
                    ],
                    [
                        'titre' => 'Carpentras (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Carpentras',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'avignon' => [
        'type' => 'commune',
        'nom' => 'Avignon',
        'dep' => '84',
        'cp' => '84000',
        'lat' => 43.9416,
        'lng' => 4.8333,
        'meta_description' => 'Ravalement de façade à Avignon, intra-muros (PSMV) ou extra-muros : enduits, nettoyage de façade, joints de pierre. Aides de la Ville. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Avignon. La ville se partage entre l\'intra-muros, enfermé dans ses remparts médiévaux, et de vastes quartiers extra-muros comme Montfavet, Saint-Chamand ou la Barthelasse. Les règles et les aides ne sont pas les mêmes des deux côtés des remparts : mieux vaut savoir où se situe votre immeuble avant de lancer un ravalement.',
        'sections' => [
            [
                'titre' => 'Le bâti à Avignon',
                'html' => '<p>Les remparts d\'Avignon, longs de 4 330 mètres, sont bâtis en <strong>molasse burdigalienne</strong>, un calcaire tendre. La région est riche en pierres calcaires, qui ont servi à construire la ville. Dans l\'intra-muros, aux rues étroites, la plupart des bâtiments ont gardé leur aspect ancien.</p><p>Hors des remparts, le PLU a recensé un patrimoine plus varié : bâti « vernaculaire provençal » (campagnes, mas, demeures), maisons Art nouveau et Art déco des faubourgs, constructions de style éclectique et ensembles du XXe siècle. Les édifices retenus sont protégés au titre de l\'article L151-19 du Code de l\'urbanisme et repérés au règlement du PLU.</p><p>Pour un ravalement, il n\'y a donc pas de recette unique : une pierre tendre, un enduit ancien et une maison des années 1930 ne se traitent pas avec les mêmes produits.</p>',
                'sources' => [
                    [
                        'titre' => 'Wikipédia : Avignon',
                        'url' => 'https://fr.wikipedia.org/wiki/Avignon',
                    ],
                    [
                        'titre' => 'PLU d\'Avignon, annexe 4 : patrimoine bâti à protéger hors périmètre PSMV (janvier 2023)',
                        'url' => 'https://avignon.fr/fileadmin/actualites/Documents/2023/06_Juin/PLU/1-3_Annexe_4_Patrimoine_bati_extramuros_Partie1.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Avignon ?',
                'html' => '<p>Tout l\'intra-muros est un <strong>site patrimonial remarquable</strong>, couvert par un plan de sauvegarde et de mise en valeur (PSMV) approuvé en 2007, puis modifié en 2013 et en 2017. Son périmètre comprend l\'intérieur de la ceinture fortifiée du XIVe siècle, le terre-plein qui longe les remparts, les allées de l\'Oulle et les berges du Rhône. Il protège les extérieurs comme certains intérieurs (portes, moulures, peintures). Son application relève de l\'État, avec la DRAC et l\'UDAP.</p><p>Le PSMV est en révision : la Ville prévoit le zonage et le nouveau règlement en 2026-2027, puis l\'approbation en 2028. Le plan actuel reste en vigueur d\'ici là.</p><p>Les <strong>remparts</strong> sont classés monument historique depuis 1906. Autour d\'un monument historique, sauf périmètre délimité par le préfet de région, la protection vise les immeubles situés dans son champ de visibilité à moins de 500 mètres, et les travaux y relèvent d\'une autorisation.</p><p>Hors du PSMV, c\'est le PLU qui s\'applique. Le service urbanisme de la mairie vous dira quelle règle vise votre adresse.</p>',
                'sources' => [
                    [
                        'titre' => 'Ville d\'Avignon : qu\'est-ce qu\'un PSMV ?',
                        'url' => 'https://www.avignon.fr/ma-ville/urbanisme/plan-de-sauvegarde-et-de-mise-en-valeur/quest-ce-quun-psmv-et-de-quoi-est-il-compose',
                    ],
                    [
                        'titre' => 'Ville d\'Avignon : révision du PSMV',
                        'url' => 'https://www.avignon.fr/ma-ville/urbanisme/plan-de-sauvegarde-et-de-mise-en-valeur/revision-du-plan-de-sauvegarde-et-de-mise-en-valeur',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : remparts et leurs abords, Avignon',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00081943',
                    ],
                    [
                        'titre' => 'Service-public.fr : travaux sur monuments historiques ou leurs alentours',
                        'url' => 'https://entreprendre.service-public.gouv.fr/vosdroits/F32190',
                    ],
                ],
            ],
            [
                'titre' => 'Aides au ravalement des façades à Avignon',
                'html' => '<p>Le 26 avril 2025, le conseil municipal a approuvé un nouveau règlement de l\'opération façade, prévue pour <strong>10 ans</strong> et prorogeable. Des aides ont encore été engagées le 20 décembre 2025. L\'opération vise le bâti intra-muros du site patrimonial remarquable et, hors des remparts, certains bâtiments seulement, comme ceux repérés au PLU.</p><p>Le règlement fixe un plafond au m² selon le bâtiment :</p><ul><li>120 € par m² dans le site patrimonial remarquable ;</li><li>90 € par m² pour un monument historique ;</li><li>60 € par m² pour un ravalement simple.</li></ul><p>Une bonification de 10 % est possible dans les rues requalifiées ou pour les pieds d\'immeubles marqués « M » au PSMV. Les aides sont accordées dans la limite du budget annuel, et jamais si les travaux ont commencé. Avant de signer un devis, contactez le service Habitat de la Ville.</p>',
                'sources' => [
                    [
                        'titre' => 'Ville d\'Avignon : délibération du 26 avril 2025, règlement des subventions pour le ravalement des façades',
                        'url' => 'https://www.avignon.fr/fileadmin/actualites/Documents/2025/05_Mai/CM/n__27.PDF',
                    ],
                    [
                        'titre' => 'Ville d\'Avignon : délibération du 20 décembre 2025, aides au ravalement des façades',
                        'url' => 'https://www.avignon.fr/fileadmin/actualites/Documents/2026/01_Janvier/CM/39.PDF',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Avignon',
                'html' => '<p>Avignon est au confluent du Rhône et de la Durance. La crue de 1856 a détruit une partie des remparts, et d\'autres ont suivi, comme celle du 2 décembre 2003. Un plan de prévention du risque inondation (PPRI) du Rhône s\'applique à la commune. Géorisques liste des arrêtés de catastrophe naturelle pour inondation jusqu\'en 2025, d\'autres pour sécheresse (2018, 2019, 2021, 2022, 2023), et signale un risque de tassements différentiels.</p><p>Le mistral souffle de 120 à 160 jours par an et peut dépasser 110 km/h. L\'ensoleillement avoisine 2 600 heures par an.</p><p>Après une crue ou une sécheresse, faites relever fissures et traces d\'humidité avant de choisir l\'enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'Wikipédia : Avignon (géographie, crues, climat)',
                        'url' => 'https://fr.wikipedia.org/wiki/Avignon',
                    ],
                    [
                        'titre' => 'Géorisques : PPRN inondation Rhône, Avignon',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130064',
                    ],
                    [
                        'titre' => 'Risques de la commune (Avignon), Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84007',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'sorgues' => [
        'type' => 'commune',
        'nom' => 'Sorgues',
        'dep' => '84',
        'cp' => '84700',
        'lat' => 44.016,
        'lng' => 4.8555,
        'meta_description' => 'Façadier à Sorgues : ravalement, enduits teintés selon la palette du PLU, nettoyage, joints de pierre. Aide communale au centre ancien. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Sorgues. La ville s\'est construite au confluent de l\'Ouvèze et du Rhône, autour d\'un centre ancien qui garde des maisons du XIVe siècle. Depuis janvier 2026, tout ravalement y passe par une déclaration préalable, et la commune aide les propriétaires de son centre historique.',
        'sections' => [
            [
                'titre' => 'Le bâti à Sorgues',
                'html' => '<p>Le pape Jean XXII fit bâtir en 1317 le premier palais pontifical de Sorgues ; après sa vente, ses pierres ont servi de matériaux de construction. Le centre ancien conserve des façades médiévales protégées : la <strong>maison de la Reine Jeanne</strong>, au 87 rue de la Tour, et l\'immeuble du 300 rue Ducrès, deux constructions du XIVe siècle inscrites au titre des monuments historiques. La seconde est jugée représentative de l\'architecture du Comtat Venaissin à cette époque.</p><p>Le PLU révisé fixe le rendu attendu dans le centre ancien (zone UA) : des enduits teintés en harmonie avec les bâtiments anciens du centre-ville, selon la palette de couleurs annexée au règlement, à grain fin et finition frotassée fin, éventuellement revêtus d\'une peinture minérale. Dans d\'autres zones, comme la zone UB, les maçonneries crépies sont talochées et les faux joints ou placages imitant la pierre ou la brique sont interdits.</p>',
                'sources' => [
                    [
                        'titre' => 'Wikipédia : Sorgues (Vaucluse)',
                        'url' => 'https://fr.wikipedia.org/wiki/Sorgues_(Vaucluse)',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : maison de la Reine Jeanne',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082169',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : immeuble, 300 rue Ducrès',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082222',
                    ],
                    [
                        'titre' => 'PLU de Sorgues : règlement écrit (18 décembre 2025)',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84129/9dd2a8cc9f59aef66cda95907cd4ebda/84129_reglement_20251218.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Sorgues ?',
                'html' => '<p>Oui. Par une délibération du 22 janvier 2026, le conseil municipal a soumis à <strong>déclaration préalable</strong> les travaux de ravalement de façade sur l\'ensemble du territoire communal. Le but affiché est de contrôler le type d\'enduit et les couleurs, pour respecter le noyau du centre-ville, ses abords et ses périphéries.</p><p>Sorgues compte aussi plusieurs monuments historiques inscrits : la façade et la couverture du château de Saint-Hubert, le château de Brantes (façades, toitures, portail, puis parc et jardin en 2016), l\'abside de la chapelle Saint-Sixte et le pont suspendu des Arméniers, construit sur un bras du Rhône en 1925-1926. Dans le champ de visibilité d\'un monument, à moins de 500 mètres, les travaux relèvent d\'une autorisation.</p><p>Le PLU révisé a été approuvé le 18 décembre 2025. Le service urbanisme de la mairie vous indiquera la teinte de la palette adaptée à votre rue.</p>',
                'sources' => [
                    [
                        'titre' => 'Ville de Sorgues : cahier du conseil municipal du 22 janvier 2026 (délibération n° 7)',
                        'url' => 'https://www.sorgues.fr/Medias/Pages/50/ComptesRendus/791/Cahier%20CM%2022.01.26.pdf',
                    ],
                    [
                        'titre' => 'Ville de Sorgues : liste des délibérations du 22 janvier 2026 (DEL_2026_07)',
                        'url' => 'https://www.sorgues.fr/Medias/Pages/50/ComptesRendus/791/Liste%20des%20d%C3%A9lib%C3%A9rations.pdf',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : château de Saint-Hubert',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082168',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : château de Brantes',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082167',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : chapelle Saint-Sixte (abside)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082166',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : pont des Arméniers',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA84000031',
                    ],
                    [
                        'titre' => 'Ville de Sorgues : Plan local d\'urbanisme',
                        'url' => 'https://www.sorgues.fr/vivre/urbanisme/plu-urbanisme.htm',
                    ],
                    [
                        'titre' => 'Service-public.fr : travaux sur monuments historiques ou leurs alentours',
                        'url' => 'https://entreprendre.service-public.gouv.fr/vosdroits/F32190',
                    ],
                ],
            ],
            [
                'titre' => 'L\'aide de la commune au ravalement des façades',
                'html' => '<p>Pour conforter l\'attractivité de son centre historique, Sorgues finance une partie des ravalements. Le conseil municipal du 25 juin 2026 a reconduit ce programme jusqu\'au <strong>31 mars 2032</strong> et adopté un nouveau règlement de soutien financier, sans changer les montants :</p><ul><li>peinture : aide calculée sur une base de 35 euros TTC par m², plafonnée à 2 500 euros ;</li><li>enduit : aide calculée sur une base de 75 euros TTC par m², plafonnée à 3 300 euros ;</li><li>dans les deux cas, l\'aide ne dépasse pas 60 % du coût des travaux.</li></ul><p>Elle s\'adresse aux propriétaires privés, particuliers ou sociétés, d\'immeubles situés dans le périmètre d\'intervention fixé par la commune, élargi notamment autour de l\'avenue Saint-Marc. Elle est versée après les travaux, sur présentation des factures. Demandez le plan du périmètre en mairie avant de déposer votre déclaration préalable.</p>',
                'sources' => [
                    [
                        'titre' => 'Ville de Sorgues : cahier du conseil municipal du 25 juin 2026 (rapport n° 19)',
                        'url' => 'https://www.sorgues.fr/Medias/Pages/50/ComptesRendus/857/Cahier%20CM%2025.06.26.pdf',
                    ],
                    [
                        'titre' => 'Ville de Sorgues : liste des délibérations du 25 juin 2026 (DEL_2026_109)',
                        'url' => 'https://www.sorgues.fr/Medias/Pages/50/ComptesRendus/857/Liste%20des%20d%C3%A9lib%C3%A9rations.pdf',
                    ],
                    [
                        'titre' => 'Ville de Sorgues : cahier du conseil municipal du 22 janvier 2026 (délibération n° 11)',
                        'url' => 'https://www.sorgues.fr/Medias/Pages/50/ComptesRendus/791/Cahier%20CM%2022.01.26.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Sorgues',
                'html' => '<p>L\'Ouvèze traverse la ville du nord-est au sud-ouest et rejoint le Rhône sur la commune. Les crues ont marqué Sorgues : en 1570, les eaux de l\'Ouvèze, refoulées par une crue du Rhône, ont envahi la ville ; en 1856, l\'eau a atteint 1,87 mètre. Deux plans de prévention du risque inondation s\'appliquent, celui du bassin de l\'Ouvèze et celui du Rhône. Géorisques signale aussi des cavités souterraines et un risque de tassements différentiels.</p><p>Le mistral, vent dominant, peut dépasser 110 km/h. Sur une maison déjà touchée par l\'eau, on contrôle les pieds de mur avant de refaire l\'enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'Wikipédia : Sorgues (Vaucluse)',
                        'url' => 'https://fr.wikipedia.org/wiki/Sorgues_(Vaucluse)',
                    ],
                    [
                        'titre' => 'Géorisques : PPRN inondation bassin de l\'Ouvèze, Sorgues',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130055',
                    ],
                    [
                        'titre' => 'Géorisques : PPRN inondation Rhône, Sorgues',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130082',
                    ],
                    [
                        'titre' => 'Risques de la commune (Sorgues), Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84129',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'le-pontet' => [
        'type' => 'commune',
        'nom' => 'Le Pontet',
        'dep' => '84',
        'cp' => '84130',
        'lat' => 43.9707,
        'lng' => 4.8614,
        'meta_description' => 'Ravalement de façade au Pontet (84) : enduits aux teintes du PLU, nettoyage de façade, joints de pierre, près de Fargues et Roberty. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre au Pontet. Commune depuis 1925 seulement, Le Pontet était auparavant un quartier d\'Avignon. Son bâti mêle un petit centre ancien, d\'anciens domaines agricoles devenus monuments ou bâtiments protégés, et des quartiers construits au XXe siècle.',
        'sections' => [
            [
                'titre' => 'Le bâti au Pontet',
                'html' => '<p>La ville tire son nom d\'un petit pont qui enjambait la roubine à l\'entrée de l\'actuel centre-ville, en bois puis en pierre au XVIe siècle. Jusqu\'au XIXe siècle, les terres étaient marécageuses et exposées aux inondations du Rhône. Charles Thomas les a drainées, et la commune s\'est développée autour de la soie, de la garance puis de l\'industrie.</p><p>Le PLU protège plusieurs bâtiments remarquables au titre de l\'article L151-19 du Code de l\'urbanisme :</p><ul><li>le Mas Beaupré, ancienne bâtisse agricole en angle droit, orientée pour se protéger du mistral ;</li><li>le château de Cassagne, ancienne bastide provençale de 1850 ;</li><li>l\'église Notre-Dame-de-Bon-Secours, des années 1850 ;</li><li>l\'hôtel de ville, installé dans l\'ancienne maison de maître du domaine de Fargues ;</li><li>le domaine de Caze et plusieurs fermes (Boch, Chavasse, des Barattes, Périgord).</li></ul><p>Dans le centre ancien, la plupart des façades sont à l\'alignement de la rue, et le PLU veut conserver ce front bâti.</p>',
                'sources' => [
                    [
                        'titre' => 'PLU du Pontet : rapport de présentation',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84092/a66e5ad8a8434373ceb304b54a2fcecd/84092_rapport_20251014.pdf',
                    ],
                    [
                        'titre' => 'Wikipédia : Le Pontet (Vaucluse)',
                        'url' => 'https://fr.wikipedia.org/wiki/Le_Pontet_(Vaucluse)',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade au Pontet ?',
                'html' => '<p>Le Pontet compte deux monuments historiques. Le <strong>château de Fargues</strong>, résidence fortifiée dont la construction est attribuée au cardinal Raymond-Guilhem de Fargues et qui fut achevée en 1395 par Georges de Ricci, a son bâtiment principal classé depuis 1982 ; le portail, les pavillons d\'entrée et plusieurs façades et toitures sont inscrits. Le <strong>domaine de Roberty</strong>, dont la maison de maître date de 1773, est inscrit depuis 1993 et classé en partie depuis 2006 ; c\'est aussi un site classé depuis 1976.</p><p>Une maison visible depuis Fargues ou Roberty, à moins de 500 mètres, entre dans leurs abords (sauf périmètre fixé par le préfet de région) : son ravalement demande alors une autorisation.</p><p>Le règlement du PLU encadre aussi les couleurs. En zone UA, qui correspond à la ZAC « Centre-Ville » créée en 1990, les teintes des enduits doivent s\'harmoniser avec les bâtiments anciens. En zone UB, autour du centre ancien, les enduits sont de couleur claire, dans des tons traditionnels de la région, sans être blancs. Le service urbanisme de la mairie vous dira quelle démarche s\'applique à votre façade.</p>',
                'sources' => [
                    [
                        'titre' => 'POP (Mérimée) : château de Fargues',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082136',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : domaine de Roberty',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00125731',
                    ],
                    [
                        'titre' => 'Wikipédia : Liste des monuments historiques de Vaucluse',
                        'url' => 'https://fr.wikipedia.org/wiki/Liste_des_monuments_historiques_de_Vaucluse',
                    ],
                    [
                        'titre' => 'Wikipédia : Le Pontet (Vaucluse)',
                        'url' => 'https://fr.wikipedia.org/wiki/Le_Pontet_(Vaucluse)',
                    ],
                    [
                        'titre' => 'PLU du Pontet : rapport de présentation',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84092/a66e5ad8a8434373ceb304b54a2fcecd/84092_rapport_20251014.pdf',
                    ],
                    [
                        'titre' => 'Service-public.fr : travaux sur monuments historiques ou leurs alentours',
                        'url' => 'https://entreprendre.service-public.gouv.fr/vosdroits/F32190',
                    ],
                    [
                        'titre' => 'PLU du Pontet : règlement',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84092/a66e5ad8a8434373ceb304b54a2fcecd/84092_reglement_20251014.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition au Pontet',
                'html' => '<p>Le Pontet est sur la rive gauche du Rhône. Au XIXe siècle, une digue construite avec la voie ferrée a protégé la ville des inondations ; un plan de prévention du risque inondation du Rhône s\'applique aujourd\'hui à la commune. Le PLU signale aussi qu\'une partie de la zone UA est inondable par débordement de la roubine Morières-Cassagne.</p><p>Géorisques recense des arrêtés de catastrophe naturelle pour inondation (dont décembre 2003, septembre 2025 et octobre 2026) et pour sécheresse (2018, 2019, 2022, 2023), ainsi qu\'un risque de tassements différentiels.</p><p>Le mistral, vent dominant, souffle de 120 à 160 jours par an et peut dépasser 110 km/h. Eau, sols qui bougent et vent laissent des traces sur les murs : un relevé des fissures et de l\'humidité guide le choix de l\'enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'PLU du Pontet : rapport de présentation',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84092/a66e5ad8a8434373ceb304b54a2fcecd/84092_rapport_20251014.pdf',
                    ],
                    [
                        'titre' => 'Géorisques : PPRN inondation Rhône, Le Pontet',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130080',
                    ],
                    [
                        'titre' => 'Risques de la commune (Le Pontet), Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84092',
                    ],
                    [
                        'titre' => 'Wikipédia : Le Pontet (Vaucluse)',
                        'url' => 'https://fr.wikipedia.org/wiki/Le_Pontet_(Vaucluse)',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'vedene' => [
        'type' => 'commune',
        'nom' => 'Vedène',
        'dep' => '84',
        'cp' => '84270',
        'lat' => 43.9736,
        'lng' => 4.9055,
        'meta_description' => 'Ravalement de façade à Vedène : enduits frotassés fin, nettoyage de façade et joints de pierre pour les maisons du village et des quartiers. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Vedène. Le village s\'est formé entre la colline Sainte-Anne et la colline de Piécaud, dans la plaine du Comtat traversée par la Sorgue. Son centre ancien garde une forte identité médiévale, autour de l\'église Saint-Thomas et de la Porte-Beffroi.',
        'sections' => [
            [
                'titre' => 'Le bâti à Vedène',
                'html' => '<p>Le rapport du PLU décrit un noyau villageois typiquement provençal : maisons de ville hautes et accolées, surtout en R+1 et R+2, le long de rues étroites et sinueuses. Le tissu est dense et continu autour de l\'église et du château, plus lâche dans les premiers faubourgs. Le château, du XIIe siècle et remanié depuis, est aujourd\'hui en grande partie habité. Le haut du village a été réhabilité.</p><p>Vedène a aussi un passé industriel : l\'<strong>usine de Beauport</strong>, ancienne fabrique de poudre de garance autorisée en 1835 au bord du canal de Vaucluse, est protégée comme monument historique.</p><p>Pour les façades du centre ancien (zone UA), le PLU demande des enduits teintés en harmonie avec la masse des bâtiments anciens du village, à grain fin et finition frotassée fin, éventuellement revêtus d\'une peinture minérale. Dans d\'autres zones, les façades sont enduites dans les couleurs traditionnelles du secteur.</p>',
                'sources' => [
                    [
                        'titre' => 'PLU de Vedène : rapport de présentation',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84141/163306b28f4189b69f0618504e3af275/84141_rapport_20241219.pdf',
                    ],
                    [
                        'titre' => 'PLU de Vedène : règlement',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84141/163306b28f4189b69f0618504e3af275/84141_reglement_20241219.pdf',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : usine de Beauport, ancienne fabrique de poudre de garance',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA84000061',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Vedène ?',
                'html' => '<p>Trois monuments historiques sont à Vedène :</p><ul><li>l\'<strong>église Saint-Thomas</strong>, de 1767, bâtie sur un plan en croix de Malte, classée en 1984 ;</li><li>la <strong>Porte-Beffroi</strong> de la place de l\'Horloge, inscrite en 1934 ;</li><li>l\'usine de Beauport, inscrite en 2011 puis classée en partie en 2015.</li></ul><p>L\'église et la Porte-Beffroi sont au cœur du centre ancien. Si votre maison est dans le champ de visibilité de l\'un de ces monuments, à moins de 500 mètres, elle est dans ses abords, sauf périmètre délimité par le préfet de région. Les travaux y relèvent alors d\'une autorisation.</p><p>Le PLU en vigueur est publié sur le Géoportail de l\'urbanisme. Avant de commander un ravalement, demandez au service urbanisme de la mairie quelle démarche s\'applique à votre adresse.</p>',
                'sources' => [
                    [
                        'titre' => 'POP (Mérimée) : église de Vedène',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082201',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : Porte-Beffroi',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082202',
                    ],
                    [
                        'titre' => 'Wikipédia : Liste des monuments historiques de Vaucluse',
                        'url' => 'https://fr.wikipedia.org/wiki/Liste_des_monuments_historiques_de_Vaucluse',
                    ],
                    [
                        'titre' => 'PLU de Vedène : rapport de présentation',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84141/163306b28f4189b69f0618504e3af275/84141_rapport_20241219.pdf',
                    ],
                    [
                        'titre' => 'Service-public.fr : travaux sur monuments historiques ou leurs alentours',
                        'url' => 'https://entreprendre.service-public.gouv.fr/vosdroits/F32190',
                    ],
                    [
                        'titre' => 'Géoportail de l\'urbanisme : PLU de Vedène',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/163306b28f4189b69f0618504e3af275',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Vedène',
                'html' => '<p>La commune est plutôt plate. D\'après le rapport du PLU, l\'ouest du territoire est exposé aux inondations de la roubine de Morières-Cassagne, et le quartier de la Calade à un risque d\'inondation par ruissellement. Géorisques recense des arrêtés de catastrophe naturelle pour inondation (notamment 2002, 2003, 2025 et 2026) et pour sécheresse (2016, 2018, 2019, 2022, 2023), ainsi qu\'un risque de tassements différentiels.</p><p>Le mistral est le vent principal et peut dépasser 110 km/h ; l\'ensoleillement avoisine 2 600 heures par an. Sur une façade exposée, ces écarts fatiguent les enduits anciens : un contrôle des fissures précède le ravalement.</p>',
                'sources' => [
                    [
                        'titre' => 'PLU de Vedène : rapport de présentation',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84141/163306b28f4189b69f0618504e3af275/84141_rapport_20241219.pdf',
                    ],
                    [
                        'titre' => 'Risques de la commune (Vedène), Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84141',
                    ],
                    [
                        'titre' => 'Wikipédia : Vedène',
                        'url' => 'https://fr.wikipedia.org/wiki/Ved%C3%A8ne',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'monteux' => [
        'type' => 'commune',
        'nom' => 'Monteux',
        'dep' => '84',
        'cp' => '84170',
        'lat' => 44.033,
        'lng' => 4.9862,
        'meta_description' => 'Ravalement de façade à Monteux : enduits teinte pierre locale, rejointoiement à la chaux, nettoyage de façade, centre historique et quartiers. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Monteux. La ville ancienne s\'est bâtie dans la plaine du Comtat, au bord de l\'Auzon, autour du donjon de la tour Clémentine. De ses remparts, il reste deux portes : la Porte Neuve et la Porte d\'Avignon.',
        'sections' => [
            [
                'titre' => 'Le bâti à Monteux',
                'html' => '<p>Le centre historique, classé en zone UA du PLU, est bâti en ordre continu. La tour Clémentine, donjon du XIe siècle où résida le pape Clément V, est le seul bâtiment du château à avoir survécu à l\'incendie de 1415. Le mur d\'enceinte a été commencé en 1358.</p><p>Le règlement du PLU donne des consignes précises pour réhabiliter une façade ancienne :</p><ul><li>éviter de décroûter les murs en moellons ; seules les pierres de taille appareillées restent apparentes ;</li><li>rejointoyer ces pierres à la chaux naturelle, au nu de la pierre, sans joints en creux ;</li><li>réenduire les linteaux en bois ;</li><li>conserver ou refaire les décors : bandeaux, encadrements en enduit lissé, frises, fenêtres en trompe-l\'œil.</li></ul><p>Pour une façade neuve, le PLU préconise notamment un enduit frotassé de teinte pierre locale, en évitant le blanc et les couleurs trop claires ou trop vives.</p>',
                'sources' => [
                    [
                        'titre' => 'Wikipédia : Monteux (Vaucluse)',
                        'url' => 'https://fr.wikipedia.org/wiki/Monteux_(Vaucluse)',
                    ],
                    [
                        'titre' => 'PLU de Monteux : règlement (article 13 des dispositions générales)',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84080/d2223928d56eb9e76cf1162b0adf223b/84080_reglement_20220321.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Monteux ?',
                'html' => '<p>Monteux compte quatre monuments historiques :</p><ul><li>la <strong>Porte Neuve</strong>, classée dès 1875 ;</li><li>la <strong>tour Clémentine</strong>, classée en 1910 ;</li><li>la porte des remparts dite <strong>Porte d\'Avignon</strong>, inscrite en 1952 ;</li><li>l\'<strong>église Notre-Dame-de-Nazareth</strong>, inscrite en 1992 pour sa charpente apparente, rare dans le Sud-Est.</li></ul><p>Les immeubles proches de ces portes et de la tour, s\'ils sont visibles depuis elles dans un rayon de 500 mètres, font partie de leurs abords (sauf périmètre délimité) : un ravalement y passe par une autorisation.</p><p>Les règles d\'aspect du PLU s\'appliquent à la plupart des zones de la commune, à l\'exception de quelques zones d\'activités et d\'équipements. Le service urbanisme de la mairie vous confirmera la démarche à suivre pour votre façade.</p>',
                'sources' => [
                    [
                        'titre' => 'POP (Mérimée) : Porte Neuve',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082083',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : tour Clémentine',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082085',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : remparts (Porte d\'Avignon)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082084',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : église Notre-Dame-de-Nazareth',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082225',
                    ],
                    [
                        'titre' => 'Wikipédia : Liste des monuments historiques de Vaucluse',
                        'url' => 'https://fr.wikipedia.org/wiki/Liste_des_monuments_historiques_de_Vaucluse',
                    ],
                    [
                        'titre' => 'Service-public.fr : travaux sur monuments historiques ou leurs alentours',
                        'url' => 'https://entreprendre.service-public.gouv.fr/vosdroits/F32190',
                    ],
                    [
                        'titre' => 'PLU de Monteux : règlement',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84080/d2223928d56eb9e76cf1162b0adf223b/84080_reglement_20220321.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Monteux',
                'html' => '<p>Le réseau hydrographique de Monteux est dense : deux cours d\'eau principaux, l\'Auzon et la Sorgue de Velleron, et de nombreux canaux. La commune est couverte par le plan de prévention du risque inondation du bassin Sud-Ouest du Mont Ventoux, qui vise des crues torrentielles ou à montée rapide ; dans les secteurs indicés « i » du PLU, les constructions doivent s\'y conformer.</p><p>Géorisques recense une douzaine d\'arrêtés de catastrophe naturelle pour inondation depuis 1982, dont 2008, 2015, 2025 et 2026, et cinq pour sécheresse (1995, 2012, 2019, 2020, 2022), ainsi qu\'un risque de tassements différentiels.</p><p>Après une inondation, on laisse sécher les pieds de mur et on vérifie l\'absence de sels avant de refaire un enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'PLU de Monteux : rapport de présentation',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84080/d2223928d56eb9e76cf1162b0adf223b/84080_rapport_20220321.pdf',
                    ],
                    [
                        'titre' => 'Géorisques : PPRN inondation Sud-Ouest du Mont Ventoux, Monteux',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130024',
                    ],
                    [
                        'titre' => 'Risques de la commune (Monteux), Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84080',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'courthezon' => [
        'type' => 'commune',
        'nom' => 'Courthézon',
        'dep' => '84',
        'cp' => '84350',
        'lat' => 44.0876,
        'lng' => 4.8868,
        'meta_description' => 'Façadier à Courthézon : ravalement, enduits, nettoyage de façade et joints de pierre près des remparts et du beffroi. Devis gratuit pour votre maison.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Courthézon. Le village garde une longue partie de ses remparts, et la Seille le traverse tandis que l\'Ouvèze borde la commune. Cinq édifices y sont protégés au titre des monuments historiques, ce qui compte pour les façades voisines.',
        'sections' => [
            [
                'titre' => 'Le bâti à Courthézon',
                'html' => '<p>Selon la base Mérimée, les fortifications de Courthézon ont été élevées à partir du XIIIe siècle et réparées aux XVIIe et XVIIIe siècles. Après leur cession par la commune en 1860, leur état s\'est nettement dégradé. La partie la plus monumentale, propriété de la ville, s\'étend sur plusieurs centaines de mètres.</p><p>La pierre est locale : les remparts ont été bâtis avec des pierres des carrières de Saint-Georges, déjà exploitées par les Romains. À la fin du XVIIIe siècle, des digues de l\'Ouvèze ont été montées avec les pierres du château démoli.</p><p>Pour un mur de ce type, la fiche conseil du CAUE de Vaucluse et de l\'UDAP rappelle que la teinte des enduits venait du <strong>sable local</strong>, le plus souvent beige-ocre ou beige-brun. Elle déconseille de remplacer un enduit ancien à la chaux par un enduit prêt à l\'emploi.</p>',
                'sources' => [
                    [
                        'titre' => 'Fortifications de la ville (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082032',
                    ],
                    [
                        'titre' => 'Courthézon (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Courth%C3%A9zon',
                    ],
                    [
                        'titre' => 'Fiche conseil façades : les couleurs (CAUE de Vaucluse et UDAP de Vaucluse)',
                        'url' => 'https://www.culture.gouv.fr/Media/Regions/Drac-Paca/Files/Aides-demarches/Demarches-et-conseils-architecture-patrimoine/Fiches-conseil/udap-de-vaucluse/Fiche-conseil-Les-couleurs',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Courthézon ?',
                'html' => '<p>Cinq monuments historiques sont recensés dans la commune :</p><ul><li>les parties subsistantes des remparts, classées en 1984 puis complétées par une inscription en 2012 ;</li><li>le beffroi (XVe et XVIIIe siècles), inscrit en 1952 ;</li><li>la fontaine Bellecroix, inscrite en 1976 ;</li><li>l\'ancien château de Val-Seille, aujourd\'hui la mairie, inscrit en 1994 ;</li><li>l\'église Saint-Denis, inscrite en totalité le 26 mars 2024.</li></ul><p>Le Géoportail de l\'urbanisme publie un périmètre des abords autour de chacun d\'eux. Dans ces abords, un projet de travaux est soumis à l\'architecte des Bâtiments de France, dont l\'avis s\'impose à la mairie.</p><p>Un ravalement avec une autre teinte ou d\'autres matériaux exige une déclaration préalable, et c\'est aussi le cas d\'un simple entretien en secteur protégé, ou partout si le conseil municipal a décidé de soumettre les ravalements à déclaration préalable. Demandez au service urbanisme de la mairie si votre maison est concernée.</p>',
                'sources' => [
                    [
                        'titre' => 'Fortifications de la ville (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082032',
                    ],
                    [
                        'titre' => 'Beffroi (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082030',
                    ],
                    [
                        'titre' => 'Fontaine Bellecroix (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082031',
                    ],
                    [
                        'titre' => 'Ancien château de Val-Seille (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00132747',
                    ],
                    [
                        'titre' => 'Église Saint-Denis (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA84000089',
                    ],
                    [
                        'titre' => 'Liste des monuments historiques de Vaucluse (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Liste_des_monuments_historiques_de_Vaucluse',
                    ],
                    [
                        'titre' => 'Servitudes et abords à Courthézon (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/map/#tile=1&lon=4.8868&lat=44.0876&zoom=15',
                    ],
                    [
                        'titre' => 'Mes travaux en site protégé : foire aux questions (ministère de la Culture)',
                        'url' => 'https://www.culture.gouv.fr/catalogue-des-demarches-et-subventions/mes-travaux-en-site-protege/foire-aux-questions',
                    ],
                    [
                        'titre' => 'Quelle autorisation d\'urbanisme pour un ravalement de façade ? (service-public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition',
                'html' => '<p>La Seille traverse le village et l\'Ouvèze borde la commune. Courthézon relève du plan de prévention du risque inondation du bassin versant de l\'Ouvèze. Géorisques liste huit arrêtés de catastrophe naturelle pour inondations et coulées de boue, de novembre 1982 à octobre 2026, dont septembre 1992 et septembre 2002.</p><p>Trois arrêtés portent sur la sécheresse (2018, 2019 et 2022). Quand les sols argileux se rétractent puis gonflent, ils peuvent provoquer des <strong>fissures obliques</strong> sur les façades. Un ravalement doit alors traiter la fissure, pas seulement la masquer.</p>',
                'sources' => [
                    [
                        'titre' => 'PPRI du bassin versant de l\'Ouvèze, Courthézon (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130039',
                    ],
                    [
                        'titre' => 'Risques à Courthézon : arrêtés de catastrophe naturelle (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84039',
                    ],
                    [
                        'titre' => 'Retrait-gonflement des argiles (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/risques/retrait-gonflement-des-argiles',
                    ],
                    [
                        'titre' => 'Courthézon (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Courth%C3%A9zon',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'chateauneuf-du-pape' => [
        'type' => 'commune',
        'nom' => 'Châteauneuf-du-Pape',
        'dep' => '84',
        'cp' => '84230',
        'lat' => 44.0602,
        'lng' => 4.8263,
        'meta_description' => 'Ravalement de façade à Châteauneuf-du-Pape : enduits et joints à la chaux naturelle comme le demande le PLU, nettoyage de façade, pierre de pays. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Châteauneuf-du-Pape. Le village s\'est construit sur et autour d\'une colline, sous le château qu\'y fit bâtir le pape Jean XXII. Dans le centre ancien, le PLU impose la chaux pour les enduits et les joints de pierre de pays.',
        'sections' => [
            [
                'titre' => 'Le bâti à Châteauneuf-du-Pape',
                'html' => '<p>Le château, résidence secondaire des papes d\'Avignon, domine le village et la vallée du Rhône. Son donjon est resté intact jusqu\'en 1944, quand les troupes allemandes contraintes d\'évacuer l\'ont dynamité.</p><p>La zone UA du PLU correspond au cœur du village et à son centre ancien, avec des constructions denses et continues le long des voies. Le règlement y fixe des règles détaillées pour les façades :</p><ul><li>les enduits sont faits au mortier de <strong>chaux naturelle</strong>, éventuellement teintée, en finition lissée, talochée ou frotassée ;</li><li>les couleurs vives et le blanc sont interdits ;</li><li>les murs en moellons de pierre de pays sont jointoyés au mortier de chaux naturelle teintée, de la couleur de la pierre, à fleur de pierre ;</li><li>il faut éviter de décroûter les vieilles façades pour mettre les moellons à nu ;</li><li>briques et parpaings doivent être enduits au mortier de chaux.</li></ul><p>Ces règles se retrouvent dans plusieurs autres zones du PLU.</p>',
                'sources' => [
                    [
                        'titre' => 'Wikipédia : Châteauneuf-du-Pape',
                        'url' => 'https://fr.wikipedia.org/wiki/Ch%C3%A2teauneuf-du-Pape',
                    ],
                    [
                        'titre' => 'PLU de Châteauneuf-du-Pape : règlement',
                        'url' => 'https://data.geopf.fr/annexes/gpu/documents/DU_84037/7c319b97db383e34310a7f94d88669ca/84037_reglement_20250331.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Châteauneuf-du-Pape ?',
                'html' => '<p>Trois monuments historiques sont sur la commune :</p><ul><li>la <strong>tour du château</strong>, classée en 1892 ;</li><li>la <strong>chapelle Saint-Théodoric</strong>, de la fin du XIIe et du XIIIe siècle, classée en 1984 avec ses peintures murales ;</li><li>les vestiges du <strong>château et du village de l\'Hers</strong>, près du Rhône, inscrits par un arrêté du 10 juillet 2023.</li></ul><p>La tour domine le village. À moins de 500 mètres d\'un monument et dans son champ de visibilité, sauf périmètre propre fixé par le préfet de région, une façade est en abords protégés et ses travaux sont soumis à autorisation.</p><p>Le PLU en vigueur est publié sur le Géoportail de l\'urbanisme. Le service urbanisme de la mairie vous confirmera la démarche pour votre façade.</p>',
                'sources' => [
                    [
                        'titre' => 'POP (Mérimée) : tour du château',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082028',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : chapelle Saint-Théodoric',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082027',
                    ],
                    [
                        'titre' => 'POP (Mérimée) : château de l\'Hers',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082029',
                    ],
                    [
                        'titre' => 'Wikipédia : Liste des monuments historiques de Vaucluse',
                        'url' => 'https://fr.wikipedia.org/wiki/Liste_des_monuments_historiques_de_Vaucluse',
                    ],
                    [
                        'titre' => 'Service-public.fr : travaux sur monuments historiques ou leurs alentours',
                        'url' => 'https://entreprendre.service-public.gouv.fr/vosdroits/F32190',
                    ],
                    [
                        'titre' => 'Géoportail de l\'urbanisme : PLU de Châteauneuf-du-Pape',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/7c319b97db383e34310a7f94d88669ca',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Châteauneuf-du-Pape',
                'html' => '<p>La commune est bordée par le Rhône à l\'ouest, et un plan de prévention du risque inondation du Rhône s\'y applique. Géorisques recense des arrêtés de catastrophe naturelle pour inondation (notamment 2002, 2003, 2008 et 2021) et pour sécheresse (2019, 2022, 2023), ainsi que des risques d\'éboulement, de glissement de terrain et de tassements différentiels.</p><p>La majeure partie du terroir est couverte de galets de quartzite roulés par le Rhône, qui emmagasinent la chaleur le jour. L\'ensoleillement avoisine 2 600 heures par an et les vents sont forts : 40 à 50 % d\'entre eux dépassent 5 m/s. Soleil et vent dessèchent vite un enduit frais : la chaux se pose hors des heures chaudes et des jours de grand vent.</p>',
                'sources' => [
                    [
                        'titre' => 'Géorisques : PPRN inondation Rhône, Châteauneuf-du-Pape',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130070',
                    ],
                    [
                        'titre' => 'Risques de la commune (Châteauneuf-du-Pape), Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84037',
                    ],
                    [
                        'titre' => 'Wikipédia : Châteauneuf-du-Pape',
                        'url' => 'https://fr.wikipedia.org/wiki/Ch%C3%A2teauneuf-du-Pape',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'piolenc' => [
        'type' => 'commune',
        'nom' => 'Piolenc',
        'dep' => '84',
        'cp' => '84420',
        'lat' => 44.1784,
        'lng' => 4.7587,
        'meta_description' => 'Façadier à Piolenc : ravalement, enduits à la chaux, nettoyage de façade et joints de pierre, entre la plaine du Rhône et l\'Aygues. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Piolenc. La commune s\'étend surtout dans la plaine du Rhône, entre le fleuve à l\'ouest et l\'Aygues au sud. Son église romane et le château de Crochans rappellent un passé ancien.',
        'sections' => [
            [
                'titre' => 'Le bâti à Piolenc',
                'html' => '<p>Le nom de Piolenc est attesté dès 998. La moitié de l\'oppidum, à l\'emplacement de l\'actuelle église Saint-Pierre, est cédée à l\'ordre de Cluny ; le lieu devient un prieuré en 1037. L\'église Saint-Pierre, son église paroissiale, date pour l\'essentiel du XIe siècle. Ses murs sont montés en moellons cassés au marteau, une maçonnerie de pierre brute.</p><p>À l\'ouest, des collines de calcaire gréseux du Crétacé supérieur, riches en fossiles, donnent du relief : les Valbonnettes, le Paty et les Cargaules. Le reste du territoire est une plaine alluviale.</p><p>Sur un mur en moellons, l\'enduit protège la maçonnerie. Il doit rester perméable à la vapeur d\'eau, ce que permet la chaux. Un rejointoiement ou un enduit au ciment sur ce type de mur risque d\'enfermer l\'humidité.</p>',
                'sources' => [
                    [
                        'titre' => 'Piolenc, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Piolenc',
                    ],
                    [
                        'titre' => 'Église Saint-Pierre de Piolenc, notice PA84000018 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA84000018',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Piolenc ?',
                'html' => '<p>Piolenc abrite notamment ces monuments historiques :</p><ul><li>l\'église Saint-Pierre, place Saint-Pierre, inscrite en 1997. Elle est l\'un des rares édifices de Provence du premier art roman méditerranéen ;</li><li>le château de Crochans, bâti en 1741-1743 sur les plans de Jean-Pierre Franque. Les façades et toitures du château et de ses communs, l\'ancienne ferme et le parc paysager sont inscrits depuis 2003.</li></ul><p>Une maison dans les abords de l\'un de ces monuments relève d\'un secteur protégé, où même un ravalement à l\'identique se déclare en mairie. Le plan local d\'urbanisme de Piolenc, approuvé le 21 octobre 2020, est téléchargeable sur le site de la mairie avec ses annexes, dont les plans de prévention des risques. Le service urbanisme, montée Abbé d\'Hugues, vous indiquera les règles qui concernent votre façade.</p>',
                'sources' => [
                    [
                        'titre' => 'Église Saint-Pierre de Piolenc, notice PA84000018 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA84000018',
                    ],
                    [
                        'titre' => 'Château de Crochans, notice PA84000039 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA84000039',
                    ],
                    [
                        'titre' => 'Plan local d\'urbanisme (mairie de Piolenc)',
                        'url' => 'https://mairie-piolenc.fr/mes-demarches/urbanisme/plan-local-durbanisme-plu',
                    ],
                    [
                        'titre' => 'Urbanisme (mairie de Piolenc)',
                        'url' => 'https://mairie-piolenc.fr/mes-demarches/urbanisme',
                    ],
                    [
                        'titre' => 'Ravaler ou repeindre une façade : quelle autorisation ? (Service-Public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Crues et climat à Piolenc',
                'html' => '<p>Le Rhône, canalisé depuis 1974, borde la commune à l\'ouest. L\'Aygues la limite au sud, et le Rieu du Foyro, autre affluent du Rhône, traverse le village. Deux plans de prévention du risque d\'inondation s\'appliquent : celui de l\'Aygues et celui du Rhône. Le climat est méditerranéen, avec environ 2 600 heures de soleil par an, des étés chauds et des vents forts fréquents.</p><p>Après les crues de 2003, l\'idée de rendre à la plaine de Piolenc-Mornas son rôle de plaine inondable a été étudiée, puis rejetée par la majorité de la population. Géorisques recense aussi des arrêtés de catastrophe naturelle pour sécheresse en 2017, 2018, 2022 et 2023. Sur une maison, ces épisodes peuvent laisser des traces d\'humidité en pied de mur ou des fissures : elles se traitent avant l\'enduit de finition.</p>',
                'sources' => [
                    [
                        'titre' => 'Piolenc, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Piolenc',
                    ],
                    [
                        'titre' => 'PPRi du Rhône, Piolenc (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DDT20020008',
                    ],
                    [
                        'titre' => 'PPRi de l\'Aygues, Piolenc (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20150021',
                    ],
                    [
                        'titre' => 'Risques de la commune (Piolenc), Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84091',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'mondragon' => [
        'type' => 'commune',
        'nom' => 'Mondragon',
        'dep' => '84',
        'cp' => '84430',
        'lat' => 44.2407,
        'lng' => 4.7326,
        'meta_description' => 'Ravalement de façade à Mondragon : enduits, joints de pierre et nettoyage, du village médiéval au bord du Rhône aux maisons de la plaine. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Mondragon. Le village médiéval s\'étage sous la colline de son château, entre le massif d\'Uchaux à l\'est et la vallée du Rhône à l\'ouest.',
        'sections' => [
            [
                'titre' => 'Le bâti à Mondragon',
                'html' => '<p>Le centre médiéval de Mondragon est dominé par son château, sur la colline au-dessus du village. On y trouve aussi les vestiges du château des Dragonet, du XIIe siècle. Le village repose sur le même plateau gréseux que Bollène, Mornas et Uchaux. Au XIXe siècle, des carrières de grès étaient exploitées dans les collines, à l\'est de la commune.</p><p>Le patrimoine religieux compte l\'église Saint-Trophime, la chapelle des Pénitents blancs, la chapelle Notre-Dame-des-Plans et la chapelle de Derboux. Côté civil, l\'hôtel de Suze est une maison remarquable, avec sa façade de style Renaissance et ses fenêtres à meneaux. Sur ce type de façade, les encadrements et les meneaux en pierre se reprennent avec un mortier de chaux proche de la pierre, et se nettoient sans abrasion.</p>',
                'sources' => [
                    [
                        'titre' => 'Mondragon, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mondragon',
                    ],
                    [
                        'titre' => 'Bollène (géographie du plateau gréseux), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Boll%C3%A8ne',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Mondragon ?',
                'html' => '<p>Parmi les monuments historiques de Mondragon, on trouve notamment :</p><ul><li>l\'hôtel de Suze, du premier quart du XVIe siècle, dont la façade et la toiture sont inscrites depuis le 28 octobre 1949 ;</li><li>la chapelle Saint-Pierre-aux-Liens, au lieu-dit Derboux, chapelle romane de la fin du XIIe siècle ornée d\'une fresque du début du XIIIe siècle, classée en 1997.</li></ul><p>Une maison située dans les abords de l\'un d\'eux est en secteur protégé. Dans ce cas, le ravalement passe par une déclaration préalable, même s\'il ne change ni la couleur ni les matériaux. La commune est dotée d\'un plan local d\'urbanisme en vigueur depuis 2018 et modifié par la suite : son règlement peut aussi fixer des règles d\'aspect. Avant de commencer, faites confirmer votre situation par le service urbanisme de la mairie.</p>',
                'sources' => [
                    [
                        'titre' => 'Hôtel de Suze, notice PA00082082 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00082082',
                    ],
                    [
                        'titre' => 'Chapelle Saint-Pierre-aux-Liens de Derboux, notice PA00135632 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00135632',
                    ],
                    [
                        'titre' => 'Avis MRAe PACA du 23 octobre 2023 sur la modification n°2 du PLU de Mondragon',
                        'url' => 'https://www.mrae.developpement-durable.gouv.fr/IMG/pdf/2023apaca54.pdf',
                    ],
                    [
                        'titre' => 'Ravaler ou repeindre une façade : quelle autorisation ? (Service-Public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Le Rhône, le Lez et les façades à Mondragon',
                'html' => '<p>Du Rhône au bourg, on croise successivement le fleuve, le canal de Donzère-Mondragon, puis le Lez, qui touche le bourg à l\'ouest. Un plan de prévention du risque d\'inondation du Rhône s\'applique à la commune. Le climat est méditerranéen, avec des étés chauds et des vents forts fréquents.</p><p>Géorisques recense pour Mondragon plusieurs arrêtés de catastrophe naturelle pour inondation, notamment en 1993, 1994, 2002, 2003, 2014, 2022 et 2024, ainsi que des arrêtés pour sécheresse entre 2017 et 2022. Une crue mouille durablement les pieds de mur. Une sécheresse fait travailler certains sols argileux et peut ouvrir des fissures. Avant un ravalement, ces fissures doivent être diagnostiquées, pas seulement masquées.</p>',
                'sources' => [
                    [
                        'titre' => 'Mondragon, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mondragon',
                    ],
                    [
                        'titre' => 'PPRi du Rhône, Mondragon (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130076',
                    ],
                    [
                        'titre' => 'Risques de la commune (Mondragon), Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84078',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'lapalud' => [
        'type' => 'commune',
        'nom' => 'Lapalud',
        'dep' => '84',
        'cp' => '84840',
        'lat' => 44.3073,
        'lng' => 4.6821,
        'meta_description' => 'Ravalement de façade à Lapalud : enduits, nettoyage et joints de pierre pour les maisons du bourg vieux et de la plaine du Rhône. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Lapalud. Le nom du village vient du latin palus, le marais : la commune occupe une plaine presque plate, bordée à l\'ouest par le Rhône. Ses crues ont longtemps dicté la façon de bâtir.',
        'sections' => [
            [
                'titre' => 'Le bâti à Lapalud',
                'html' => '<p>Au XIVe siècle, Lapalud était entourée de remparts. Le village s\'est alors partagé en deux : le bourg vieux, enfermé dans les fortifications, et le bourg neuf, hors des murs. La promenade des Platanes et le cours du Barry étaient autrefois de grands fossés remplis d\'eau.</p><p>Plusieurs bâtiments rappellent cette histoire : la porte Jullien-Couston, porte édifiée au début du XIXe siècle, l\'hôtel Malijac, qui était la plus vaste demeure du village, le Portalet, que l\'on appelle parfois « le château », et l\'hôtel de ville.</p><p>Face au fleuve, les anciens bâtissaient leurs maisons sur des emplacements un peu surélevés. Ils logeaient leurs bêtes dans une écurie en hauteur, « lou recati », où elles se mettaient à l\'abri en cas d\'inondation. Dans une plaine longtemps marécageuse, les pieds de murs anciens méritent un examen attentif avant tout nouvel enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'Lapalud, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Lapalud',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Lapalud ?',
                'html' => '<p>À Lapalud, la tour du clocher de l\'église Saint-Pierre-aux-Liens est inscrite au titre des monuments historiques depuis le 8 août 1973. Autour d\'elle, les maisons situées dans les abords du monument sont en secteur protégé : un ravalement, même à l\'identique, y passe par une déclaration préalable.</p><p>Ailleurs dans la commune, une déclaration préalable reste nécessaire dès que vous changez la couleur ou les matériaux de la façade ; un ravalement à l\'identique en est dispensé, sauf si le conseil municipal a décidé de soumettre les ravalements à déclaration préalable. Le plan local d\'urbanisme, approuvé le 2 juillet 2018, a remplacé le plan d\'occupation des sols de 1993. Il peut fixer des règles d\'aspect extérieur. Renseignez-vous auprès du service urbanisme de la mairie, qui reste le bon interlocuteur pour confirmer les règles applicables à votre maison.</p>',
                'sources' => [
                    [
                        'titre' => 'Église Saint-Pierre-aux-Liens, notice PA00082060 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00082060',
                    ],
                    [
                        'titre' => 'Décision MRAe PACA 2022 sur la modification simplifiée n°1 du PLU de Lapalud',
                        'url' => 'https://www.mrae.developpement-durable.gouv.fr/IMG/pdf/2022dkpaca21.pdf',
                    ],
                    [
                        'titre' => 'Avis MRAe PACA 2017 sur le projet de PLU de Lapalud',
                        'url' => 'https://www.mrae.developpement-durable.gouv.fr/IMG/pdf/avis_mrae_2017-1383.pdf',
                    ],
                    [
                        'titre' => 'Ravaler ou repeindre une façade : quelle autorisation ? (Service-Public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Le Rhône et le climat à Lapalud',
                'html' => '<p>Le Rhône borde la commune à l\'ouest et le Lauzon la traverse. Le fleuve a souvent débordé, et a parfois changé de cours. Les crues les plus désastreuses furent celles de 1840 et surtout de 1856, où 120 maisons furent détruites. Mis en service en 1952, le canal de Donzère-Mondragon a pratiquement asséché les terres. Le Rhône a pourtant encore connu de grandes crues en 2002, puis en 2003.</p><p>Un plan de prévention du risque d\'inondation du Rhône s\'applique aujourd\'hui à Lapalud, et le territoire est aussi concerné par le retrait-gonflement des argiles. Le climat est méditerranéen, avec un très bon ensoleillement et des vents forts fréquents. Sur une façade, l\'humidité remonte par le bas après une crue, et le vent dépose poussières et pollens sur les murs exposés : un nettoyage doux suffit souvent avant de juger de l\'état réel de l\'enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'Lapalud, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Lapalud',
                    ],
                    [
                        'titre' => 'PPRi du Rhône, Lapalud (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130074',
                    ],
                    [
                        'titre' => 'Avis MRAe PACA 2017 sur le projet de PLU de Lapalud (risques)',
                        'url' => 'https://www.mrae.developpement-durable.gouv.fr/IMG/pdf/avis_mrae_2017-1383.pdf',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'camaret-sur-aigues' => [
        'type' => 'commune',
        'nom' => 'Camaret-sur-Aigues',
        'dep' => '84',
        'cp' => '84850',
        'lat' => 44.1551,
        'lng' => 4.8911,
        'meta_description' => 'Façadier à Camaret-sur-Aigues : ravalement, enduits, nettoyage de façade et joints de pierre, du vieux centre aux quartiers récents. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Camaret-sur-Aigues. Le sol de la commune est surtout fait d\'alluvions, et l\'Aygues (ou Eygues) passe au nord du bourg. Celui-ci conserve des traces de ses fortifications, dont une porte et une tour protégées.',
        'sections' => [
            [
                'titre' => 'Le bâti à Camaret-sur-Aigues',
                'html' => '<p>Le 7 mai 1416, les syndics de la communauté signent un prix-fait pour édifier de nouveaux remparts. En 1565, l\'enceinte s\'ouvre par trois portes ; deux autres, celle de la Brèche et celle de la Tour, sont percées plus tard.</p><p>Deux éléments sont aujourd\'hui inscrits aux monuments historiques : la <strong>porte de ville, dite le Ravelin</strong>, surmontée d\'un campanile et d\'une horloge (inscrite en 1927), et la <strong>tour sarrasine</strong> de la rue de la Tour (inscrite en 2018).</p><p>Dans le vieux centre (zone UA du PLU), les façades doivent être enduites, avec des matériaux homogènes et des tons accordés à l\'architecture traditionnelle locale. Les travaux d\'entretien doivent tendre à conserver ou à retrouver la qualité d\'origine du bâtiment.</p><p>Pour la teinte, la fiche conseil du CAUE de Vaucluse et de l\'UDAP conseille de partir des couleurs proches (terres, végétation, façades voisines) et de faire des essais avant de traiter tout le mur.</p>',
                'sources' => [
                    [
                        'titre' => 'Porte de ville (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00081991',
                    ],
                    [
                        'titre' => 'Tour fortifiée dite tour sarrasine (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA84000075',
                    ],
                    [
                        'titre' => 'Liste des monuments historiques de Vaucluse (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Liste_des_monuments_historiques_de_Vaucluse',
                    ],
                    [
                        'titre' => 'Camaret-sur-Aigues (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Camaret-sur-Aigues',
                    ],
                    [
                        'titre' => 'PLU de Camaret-sur-Aigues, règlement (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/1ef0f719a681be14e16dabf107154311',
                    ],
                    [
                        'titre' => 'Fiche conseil façades : les couleurs (CAUE de Vaucluse et UDAP de Vaucluse)',
                        'url' => 'https://www.culture.gouv.fr/Media/Regions/Drac-Paca/Files/Aides-demarches/Demarches-et-conseils-architecture-patrimoine/Fiches-conseil/udap-de-vaucluse/Fiche-conseil-Les-couleurs',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Camaret-sur-Aigues ?',
                'html' => '<p>Près du Ravelin ou de la tour sarrasine, une maison peut se trouver dans les abords d\'un monument historique : l\'architecte des Bâtiments de France doit alors donner son accord au projet. Partout, le PLU (modification n°3) fixe aussi ses propres règles.</p><p>Points à connaître en zone UA :</p><ul><li>les matériaux destinés à être enduits ne restent pas à nu ;</li><li>les bardages métalliques sont interdits sur les façades sur rue ;</li><li>les climatiseurs ne doivent pas se voir depuis la rue, ou être encastrés s\'ils sont en façade visible ;</li><li>une antenne parabolique en façade est peinte de la même teinte que le mur.</li></ul><p>Une nouvelle couleur ou un nouveau matériau impose une déclaration préalable. La mairie vous dira si d\'autres règles s\'appliquent à votre maison.</p>',
                'sources' => [
                    [
                        'titre' => 'PLU de Camaret-sur-Aigues, règlement, modification n°3 (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/1ef0f719a681be14e16dabf107154311',
                    ],
                    [
                        'titre' => 'Mes travaux en site protégé : foire aux questions (ministère de la Culture)',
                        'url' => 'https://www.culture.gouv.fr/catalogue-des-demarches-et-subventions/mes-travaux-en-site-protege/foire-aux-questions',
                    ],
                    [
                        'titre' => 'Porte de ville (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00081991',
                    ],
                    [
                        'titre' => 'Quelle autorisation d\'urbanisme pour un ravalement de façade ? (service-public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition',
                'html' => '<p>Une partie de la commune est couverte par le plan de prévention du risque inondation de l\'Aygues, de la Meyne et du Rieu. Ses prescriptions s\'ajoutent au règlement du PLU, qui demande par exemple en zone UA des clôtures perméables à 100 % pour laisser l\'eau s\'écouler.</p><p>Géorisques recense cinq arrêtés de catastrophe naturelle pour inondations (1982, 1991, 1994, 2002 et 2003) et quatre pour la sécheresse (2017, 2019, 2022 et 2024). Ces sécheresses font bouger les sols argileux : les <strong>fissures obliques</strong> qui en résultent sont à traiter avant tout nouvel enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'PPRI du bassin versant de l\'Aygues, Camaret-sur-Aigues (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20150017',
                    ],
                    [
                        'titre' => 'PLU de Camaret-sur-Aigues, règlement (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/1ef0f719a681be14e16dabf107154311',
                    ],
                    [
                        'titre' => 'Risques à Camaret-sur-Aigues : arrêtés de catastrophe naturelle (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84029',
                    ],
                    [
                        'titre' => 'Retrait-gonflement des argiles (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/risques/retrait-gonflement-des-argiles',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'serignan-du-comtat' => [
        'type' => 'commune',
        'nom' => 'Sérignan-du-Comtat',
        'dep' => '84',
        'cp' => '84830',
        'lat' => 44.1933,
        'lng' => 4.8496,
        'meta_description' => 'Ravalement de façade à Sérignan-du-Comtat : enduits et joints à la chaux, nettoyage de façade, respect du bâti ancien du village. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Sérignan-du-Comtat. La commune s\'étend entre la plaine de l\'Aygue et les flancs est du massif d\'Uchaux. Elle compte trois monuments historiques, dont l\'Harmas où l\'entomologiste Jean-Henri Fabre a vécu jusqu\'à sa mort en 1915.',
        'sections' => [
            [
                'titre' => 'Le bâti à Sérignan-du-Comtat',
                'html' => '<p>Le PLU décrit le centre ancien (zone UA) comme un tissu où le bâti est très dense. Dans la commune, trois édifices sont protégés :</p><ul><li>l\'<strong>Harmas</strong>, maison construite en 1842 pour le général de Dianoux et achetée en 1879 par Jean-Henri Fabre, classée en 1998 avec son jardin, son portail et ses murs de clôture ;</li><li>l\'<strong>église Saint-Étienne</strong>, de la seconde moitié du XVIIIe siècle, classée en 1978 ;</li><li>la <strong>maison dite de Diane de Poitiers</strong>, inscrite en 1994 : son premier niveau date de la fin du XVe siècle, le second a été ajouté au XVIIe.</li></ul><p>Pour les maisons anciennes bâties en pierre, chaux, terre et sable, le PLU proscrit le ciment, incompatible avec ces matériaux : il bloque les échanges d\'air et d\'eau et provoque remontées capillaires et fissures. Il recommande la chaux hydraulique naturelle ou, mieux, un mortier de chaux aérienne CL90.</p>',
                'sources' => [
                    [
                        'titre' => 'L\'Harmas de J.-H. Fabre (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA84000007',
                    ],
                    [
                        'titre' => 'Église Saint-Étienne (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00082165',
                    ],
                    [
                        'titre' => 'Maison dite de Diane de Poitiers (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00132927',
                    ],
                    [
                        'titre' => 'Liste des monuments historiques de Vaucluse (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Liste_des_monuments_historiques_de_Vaucluse',
                    ],
                    [
                        'titre' => 'PLU de Sérignan-du-Comtat, règlement (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/523097ae10a831483341c86b472368dc',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Sérignan-du-Comtat ?',
                'html' => '<p>Les façades proches de l\'église, de l\'Harmas ou de la maison de Diane de Poitiers peuvent relever des abords de ces monuments : l\'avis de l\'architecte des Bâtiments de France (ABF) y conditionne alors l\'autorisation. Le PLU prévoit d\'ailleurs que les teintes soient choisies après avis de l\'ABF ou de l\'architecte conseil, selon le cas.</p><p>Ses règles sur l\'aspect extérieur :</p><ul><li>enduits grésés, talochés lisses ou grattés fins ; enduits écrasés ou projetés écrasés interdits ;</li><li>pas d\'enduit ni de peinture blancs, mais les tons de la pierre et des badigeons traditionnels locaux ;</li><li>pierre de taille de qualité laissée apparente, avec des joints à la chaux de même tonalité, jamais en saillie.</li></ul><p>Les éléments bâtis repérés par le PLU pour leur intérêt patrimonial demandent une déclaration préalable avant toute modification. Avant de choisir un enduit, interrogez la mairie de Sérignan sur la situation de votre parcelle.</p>',
                'sources' => [
                    [
                        'titre' => 'PLU de Sérignan-du-Comtat, règlement, modification n°1 (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/523097ae10a831483341c86b472368dc',
                    ],
                    [
                        'titre' => 'Mes travaux en site protégé : foire aux questions (ministère de la Culture)',
                        'url' => 'https://www.culture.gouv.fr/catalogue-des-demarches-et-subventions/mes-travaux-en-site-protege/foire-aux-questions',
                    ],
                    [
                        'titre' => 'Quelle autorisation d\'urbanisme pour un ravalement de façade ? (service-public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition',
                'html' => '<p>Le Béal coupe la commune du nord au sud avant de rejoindre l\'Aygue, où se trouve le point le plus bas du territoire. Sérignan est couverte par le plan de prévention du risque inondation de l\'Aygues. Géorisques recense dix arrêtés de catastrophe naturelle pour inondations, dont quatre depuis 2018.</p><p>Dans le centre ancien, le PLU signale des secteurs à risque d\'inondation et un secteur sensible au ruissellement des eaux pluviales, soumis à des prescriptions particulières. À l\'ouest, le massif d\'Uchaux relève d\'un plan de prévention du risque incendie de forêt, approuvé en 2011.</p>',
                'sources' => [
                    [
                        'titre' => 'Sérignan-du-Comtat (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/S%C3%A9rignan-du-Comtat',
                    ],
                    [
                        'titre' => 'PPRI Aygues, Sérignan-du-Comtat (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20150025',
                    ],
                    [
                        'titre' => 'Risques à Sérignan-du-Comtat : arrêtés de catastrophe naturelle (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84127',
                    ],
                    [
                        'titre' => 'PLU de Sérignan-du-Comtat, règlement : risques inondation, ruissellement et incendie de forêt (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/523097ae10a831483341c86b472368dc',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'jonquieres' => [
        'type' => 'commune',
        'nom' => 'Jonquières',
        'dep' => '84',
        'cp' => '84150',
        'lat' => 44.1324,
        'lng' => 4.9144,
        'meta_description' => 'Ravalement de façade à Jonquières (84) : enduits ton sable, nettoyage, joints de pierre, dans le respect du PLU du village. Devis gratuit sur demande.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Jonquières. La commune s\'étend sur une plaine alluvionnaire arrosée par l\'Ouvèze à l\'est et par le Petit Roanel. Son PLU fixe des règles précises pour les façades du village ancien, et le hameau de Causans est protégé au titre des monuments historiques.',
        'sections' => [
            [
                'titre' => 'Le bâti à Jonquières',
                'html' => '<p>Le PLU décrit la zone UA comme le centre urbain traditionnel, où les maisons sont bâties en ordre continu, à l\'alignement des rues et des places. Le règlement vise à conserver son caractère.</p><p>Il contient une remarque utile pour qui veut « décroûter » sa façade : <strong>la pierre apparente est un traitement moderne, postérieur à la Seconde Guerre mondiale</strong>. Une façade ancienne déjà enduite doit donc être renduite, et l\'enduit peut être restitué là où il existait autrefois. La pierre rejointée reste possible sur les pignons et les bâtiments utilitaires. Dans le secteur UAa, qui correspond au château de Beauregard, la pierre de taille est autorisée pour garder un aspect cohérent.</p><p>En restauration, les ornements de façade sont à conserver, voire à refaire à l\'identique s\'ils ont été abîmés ou supprimés.</p>',
                'sources' => [
                    [
                        'titre' => 'PLU de Jonquières, règlement, modification n°4 (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/e6da04a914cfeca2c0763a4044ad7b10',
                    ],
                    [
                        'titre' => 'Jonquières (Vaucluse) (Wikipédia)',
                        'url' => 'https://fr.wikipedia.org/wiki/Jonqui%C3%A8res_(Vaucluse)',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Jonquières ?',
                'html' => '<p>Le domaine dit <strong>la Terre de Causans</strong> est inscrit aux monuments historiques depuis le 31 janvier 1997. L\'inscription porte sur les façades et toitures du château et de ses communs, et sur celles de tout le hameau, église et ancien presbytère compris. Le château, d\'origine médiévale, a été modernisé à la Renaissance puis remonté au XVIIe siècle après les guerres de Religion.</p><p>Dans le village, le règlement de la zone UA impose :</p><ul><li>des enduits d\'aspect lisse ou gratté fin, sans enduit au rouleau ni à la tyrolienne ;</li><li>des teintes mates, toujours de ton sable, jamais blanches ;</li><li>en cas de ravalement, le traitement de toutes les façades en même temps, souches de cheminée et murs aveugles compris.</li></ul><p>Toute modification de teinte ou de matériau passe par une déclaration préalable. Le service urbanisme de la mairie vous confirmera la démarche pour votre adresse.</p>',
                'sources' => [
                    [
                        'titre' => 'Domaine dit La Terre de Causans (POP, base Mérimée)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA84000014',
                    ],
                    [
                        'titre' => 'PLU de Jonquières, règlement, modification n°4 (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/e6da04a914cfeca2c0763a4044ad7b10',
                    ],
                    [
                        'titre' => 'Quelle autorisation d\'urbanisme pour un ravalement de façade ? (service-public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition',
                'html' => '<p>Jonquières est soumise au plan de prévention du risque inondation de l\'Ouvèze, approuvé le 30 avril 2009. Partiellement annulé par le tribunal administratif de Nîmes en 2011, il a été pleinement rétabli par la cour administrative d\'appel de Marseille le 20 juin 2013. Géorisques compte quatre arrêtés de catastrophe naturelle pour inondations : 1982, 1992, 2002 et 2003.</p><p>La commune a aussi été reconnue en catastrophe naturelle pour la sécheresse en 2017, 2023 et 2024. Ces épisodes font travailler les sols argileux et se traduisent souvent par des <strong>fissures en façade</strong>, à diagnostiquer avant de refaire l\'enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'PLU de Jonquières, règlement : prise en compte des risques (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/e6da04a914cfeca2c0763a4044ad7b10',
                    ],
                    [
                        'titre' => 'PPRI du bassin versant de l\'Ouvèze, Jonquières (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130044',
                    ],
                    [
                        'titre' => 'Risques à Jonquières : arrêtés de catastrophe naturelle (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=84056',
                    ],
                    [
                        'titre' => 'Retrait-gonflement des argiles (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/risques/retrait-gonflement-des-argiles',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'caderousse' => [
        'type' => 'commune',
        'nom' => 'Caderousse',
        'dep' => '84',
        'cp' => '84860',
        'lat' => 44.1155,
        'lng' => 4.746,
        'meta_description' => 'Ravalement de façade à Caderousse : enduits, nettoyage et joints de pierre pour les maisons du village ceint de sa digue sur le Rhône. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Caderousse. Le village, au bord du Rhône, est entièrement entouré d\'une digue en pierre du XIXe siècle, percée de deux portes. Sur la façade de l\'hôtel de ville, des plaques rappellent les crues de 1827, 1840 et 1856.',
        'sections' => [
            [
                'titre' => 'Le bâti à Caderousse',
                'html' => '<p>Le premier noyau du village s\'est formé autour de la chapelle Saint-Martin, plus au nord, mais les crues du Rhône ont obligé à le déplacer. Au cœur du bourg actuel subsistent les vestiges du château de la famille d\'Ancezune et une chapelle seigneuriale. L\'église Saint-Michel, de style romano-gothique, conserve une abside semi-circulaire romane.</p><p>La digue d\'enceinte est l\'ouvrage le plus frappant. Elle mesure 1 716 mètres de long et près de neuf mètres de haut au-dessus de l\'étiage. C\'est un remblai de terre, revêtu côté extérieur d\'un perré maçonné et coiffé d\'un parapet en dalles de pierre. On y entre par la porte Léon-Roche, dite porte d\'Orange, à l\'est, et par la porte de Castellan, au nord-ouest.</p><p>Dans ce bourg serré derrière sa digue, les façades anciennes ont souvent connu l\'eau. Un ravalement commence donc par regarder l\'état des pieds de mur et des anciens enduits.</p>',
                'sources' => [
                    [
                        'titre' => 'Caderousse, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Caderousse',
                    ],
                    [
                        'titre' => 'Digue d\'enceinte de la ville, notice PA84000028 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA84000028',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Caderousse ?',
                'html' => '<p>Caderousse compte notamment ces monuments historiques :</p><ul><li>l\'église Saint-Michel, du XVe siècle : la chapelle d\'Ancezune est classée depuis 1905 et le clocher à arcades depuis 1946 ;</li><li>la chapelle Saint-Martin, ancien prieuré du XIIe siècle, inscrite en 1932 ;</li><li>la digue d\'enceinte, inscrite en 2001.</li></ul><p>La digue entoure tout le village : une bonne partie des maisons du bourg peut donc se trouver dans les abords d\'un monument. En secteur protégé, un ravalement passe par une déclaration préalable, même sans changement de teinte ni de matériaux. Le plan local d\'urbanisme de Caderousse a été approuvé le 27 février 2020. Demandez au service urbanisme de la mairie de confirmer les règles pour votre adresse.</p>',
                'sources' => [
                    [
                        'titre' => 'Église Saint-Michel, notice PA00081990 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00081990',
                    ],
                    [
                        'titre' => 'Chapelle Saint-Martin, notice PA00081989 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00081989',
                    ],
                    [
                        'titre' => 'Digue d\'enceinte de la ville, notice PA84000028 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA84000028',
                    ],
                    [
                        'titre' => 'Avis MRAe PACA du 26 juin 2023 sur la modification n°1 du PLU de Caderousse',
                        'url' => 'https://www.mrae.developpement-durable.gouv.fr/IMG/pdf/2023acpaca48.pdf',
                    ],
                    [
                        'titre' => 'Ravaler ou repeindre une façade : quelle autorisation ? (Service-Public.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Le Rhône et les crues à Caderousse',
                'html' => '<p>Le Rhône longe la commune à l\'ouest et au sud, où l\'Aygues le rejoint. Les crues sont attestées dès 1226. Le 23 septembre 1471, le fleuve franchit les digues et les remparts et détruit le quartier des cabanes, soit environ 80 maisons. Un perré de pierre sèche protégeait déjà l\'enceinte à cette époque. Après la crue de mai 1856, la ville décide de renforcer sa digue.</p><p>La digue a protégé le village des fréquentes crues du Rhône jusqu\'aux aménagements de la Compagnie nationale du Rhône, dans les années 1960-1970. Aujourd\'hui, deux plans de prévention du risque d\'inondation s\'appliquent à Caderousse : celui du Rhône et celui du bassin de l\'Aygues. Sur un mur qui a déjà été inondé, un enduit à la chaux, qui laisse sortir l\'humidité, est généralement préférable à un enduit étanche.</p>',
                'sources' => [
                    [
                        'titre' => 'Caderousse, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Caderousse',
                    ],
                    [
                        'titre' => 'Digue d\'enceinte de la ville, notice PA84000028 (POP, ministère de la Culture)',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA84000028',
                    ],
                    [
                        'titre' => 'PPRi du Rhône, Caderousse (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20130068',
                    ],
                    [
                        'titre' => 'PPRi du bassin de l\'Aygues, Caderousse (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/84DREAL20150015',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'pierrelatte' => [
        'type' => 'commune',
        'nom' => 'Pierrelatte',
        'dep' => '26',
        'cp' => '26700',
        'lat' => 44.3634,
        'lng' => 4.6887,
        'meta_description' => 'Ravalement, enduits, nettoyage de façade et joints de pierre à Pierrelatte, du vieux bourg au pied du rocher aux maisons de la plaine. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Pierrelatte. La ville s\'est construite autour d\'un rocher calcaire isolé, haut de 32 mètres, qui lui a donné son nom. Le vieux bourg, la Grande-Rue et les quartiers de la plaine du Rhône posent des questions de façade très différentes.',
        'sections' => [
            [
                'titre' => 'Le bâti à Pierrelatte',
                'html' => '<p>Le rocher, classé parmi les sites protégés en 1921, est au cœur de la ville : son nom vient de « pierre large ». En 1475, Louis XI y fit édifier un château fort, et le bourg s\'est développé autour. Le centre ancien garde une partie de son enceinte du XIIIe siècle avec une porte fortifiée gothique, des maisons à accolades gothiques et à façades Renaissance, des halles de 1611 et un lavoir du XVIIe siècle.</p><p>Au 54 Grande-Rue, un hôtel du XVIIIe siècle a ses façades et toitures inscrites au titre des monuments historiques depuis 1982, ainsi que son escalier à rampe en fer forgé.</p><p>Sur ces façades anciennes, le ravalement s\'adapte à ce qui est en place : accolades et encadrements sculptés à nettoyer sans les user, enduit à refaire autour, joints de pierre à reprendre. Une maison récente de la plaine demande un tout autre chantier, souvent un nettoyage ou une nouvelle finition.</p>',
                'sources' => [
                    [
                        'titre' => 'Rocher de Pierrelatte, fiche de présentation du site classé, DREAL Auvergne-Rhône-Alpes',
                        'url' => 'https://www.auvergne-rhone-alpes.developpement-durable.gouv.fr/IMG/pdf/rocher_de_pierrelatte-_fiche_de_presentation.pdf',
                    ],
                    [
                        'titre' => 'Pierrelatte, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Pierrelatte',
                    ],
                    [
                        'titre' => 'Hôtel, 54 Grande-Rue, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117010',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Pierrelatte ?',
                'html' => '<p>À Pierrelatte, deux protections sont à connaître. La première est l\'hôtel du 54 Grande-Rue, monument historique. Tant qu\'aucun périmètre n\'a été délimité autour de lui, une maison entre dans ses abords si elle se trouve à moins de 500 mètres et dans son champ de visibilité. Changer l\'aspect extérieur d\'une telle maison suppose alors l\'accord de l\'Architecte des Bâtiments de France. La seconde est le rocher, site classé depuis le 16 avril 1921.</p><p>Ailleurs dans la ville, refaire une façade à l\'identique ne réclame aucune démarche, à condition d\'être hors secteur protégé et que le conseil municipal n\'ait pas rendu la déclaration préalable obligatoire pour les ravalements. Une nouvelle teinte ou un autre matériau impose en revanche cette déclaration. Le PLU de Pierrelatte se consulte sur le Géoportail de l\'urbanisme, et la ville oriente vers un téléservice pour déposer les demandes d\'urbanisme. Avant tout chantier, interrogez le service urbanisme de la mairie sur la règle qui vaut pour votre façade.</p>',
                'sources' => [
                    [
                        'titre' => 'Hôtel, 54 Grande-Rue, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117010',
                    ],
                    [
                        'titre' => 'Réaliser des travaux en abords d\'un monument historique, ministère de la Culture',
                        'url' => 'https://www.culture.gouv.fr/fr/Thematiques/Monuments-Sites/Interventions-demarches/Travaux-sur-un-objet-un-immeuble-un-espace/Realiser-des-travaux-en-abords-d-un-monument-historique',
                    ],
                    [
                        'titre' => 'Rocher de Pierrelatte, fiche de présentation du site classé, DREAL Auvergne-Rhône-Alpes',
                        'url' => 'https://www.auvergne-rhone-alpes.developpement-durable.gouv.fr/IMG/pdf/rocher_de_pierrelatte-_fiche_de_presentation.pdf',
                    ],
                    [
                        'titre' => 'Repeindre ou ravaler sa façade : quelle autorisation ? (service-public.gouv.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                    [
                        'titre' => 'PLU de Pierrelatte, Géoportail de l\'urbanisme',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/aa1c584ccf41352a6729164dd8fd2927',
                    ],
                    [
                        'titre' => 'Urbanisme, ville de Pierrelatte',
                        'url' => 'https://www.ville-pierrelatte.fr/accueil/quotidien/urbanisme',
                    ],
                ],
            ],
            [
                'titre' => 'Le Rhône et le mistral à Pierrelatte',
                'html' => '<p>Pierrelatte est située dans la vallée du Rhône. Selon son document d\'information communal sur les risques majeurs (DICRIM) de 2008, l\'inondation est le danger récurrent de la commune : la ville recense chaque année les habitants en zone inondable et dispose d\'une équipe chargée de l\'entretien des digues. La dernière grande inondation du Rhône y date de 1856.</p><p>Le vent compte aussi. Selon Météo-France, le couloir rhodanien est le plus étroit entre Valence et Donzère, ce qui accélère le mistral, un vent sec de secteur nord qui peut souffler plusieurs jours, voire plus d\'une semaine. Une façade bien enduite protège le mur de l\'humidité et de la conjugaison du vent et de la pluie.</p>',
                'sources' => [
                    [
                        'titre' => 'DICRIM de Pierrelatte (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/DICRIM/26235',
                    ],
                    [
                        'titre' => 'Pierrelatte, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Pierrelatte',
                    ],
                    [
                        'titre' => 'Le mistral, vent régional, Météo-France',
                        'url' => 'https://meteofrance.com/actualites-et-dossiers/comprendre-la-meteo/le-mistral-vent-regional',
                    ],
                    [
                        'titre' => 'Fiche conseil n°8 : les enduits à la chaux, DRAC Auvergne-Rhône-Alpes',
                        'url' => 'https://www.culture.gouv.fr/Media/medias-creation-rapide/Fiche-n-8-Les-enduits-a-la-chaux',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'montelimar' => [
        'type' => 'commune',
        'nom' => 'Montélimar',
        'dep' => '26',
        'cp' => '26200',
        'lat' => 44.5545,
        'lng' => 4.7454,
        'meta_description' => 'Ravalement de façade à Montélimar : enduits à la chaux, nettoyage et joints de pierre, dans le site patrimonial remarquable ou ailleurs. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Montélimar. Son centre-ville, où se dresse le château des Adhémar, est classé site patrimonial remarquable depuis 2024. La Ville y mène aussi une politique suivie de rénovation des façades, avec des aides et, pour certains immeubles, une obligation de travaux.',
        'sections' => [
            [
                'titre' => 'Le bâti à Montélimar',
                'html' => '<p>Le cœur de Montélimar garde un plan hérité de la ville gallo-romaine, puis une croissance médiévale en cercles autour du centre. Dans les vieux quartiers, on trouve des fenêtres à meneaux, des escaliers à vis, des ferronneries, d\'anciens hôtels particuliers et des maisons fortes.</p><p>Plusieurs façades de ce centre sont protégées au titre des monuments historiques : la maison dite de Diane de Poitiers (façade, toitures et cabinet peint), la galerie d\'arcades, l\'hôtel de Chabrillan et l\'hôtel du Puy-Montbrun sont inscrits. Le château des Adhémar, dont la construction principale date du XIIe siècle, est classé depuis 1889.</p><p>Sur ce type d\'immeuble, un ravalement ne se limite pas à repeindre : il faut préserver les encadrements, les ferronneries et les détails d\'origine, et choisir des techniques qui ne les abîment pas.</p>',
                'sources' => [
                    [
                        'titre' => 'Montélimar, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mont%C3%A9limar',
                    ],
                    [
                        'titre' => 'Château des Adhémar ou des Papes, notice Mérimée PA00116988 (POP, ministère de la Culture)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00116988',
                    ],
                    [
                        'titre' => 'Monuments historiques de Montélimar (Monumentum)',
                        'url' => 'https://monumentum.fr/commune/26198/montelimar',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Montélimar ?',
                'html' => '<p>Le centre-ville est classé <strong>site patrimonial remarquable</strong> par arrêté ministériel du 30 septembre 2024. Un plan de valorisation de l\'architecture et du patrimoine (PVAP), destiné à encadrer les travaux de rénovation dans ce périmètre, a été soumis à enquête publique du 15 mai au 16 juin 2026.</p><p>Repeindre ou ravaler à l\'identique ne demande en principe aucune formalité, sauf si le conseil municipal a décidé de soumettre les ravalements à déclaration préalable. Mais dans un secteur protégé, comme un site patrimonial remarquable ou les abords d\'un monument historique, une déclaration préalable est obligatoire.</p><p>La Ville applique aussi une politique de ravalement obligatoire : certaines façades du centre sont placées sous obligation de réfection. Le PLU relève de Montélimar-Agglomération. Avant tout devis, faites confirmer par le service urbanisme les règles qui s\'appliquent à votre adresse.</p>',
                'sources' => [
                    [
                        'titre' => 'Arrêté du 30 septembre 2024 portant classement du site patrimonial remarquable de Montélimar (AIDA, INERIS)',
                        'url' => 'https://aida.ineris.fr/reglementation/arrete-300924-portant-classement-site-patrimonial-remarquable-montelimar',
                    ],
                    [
                        'titre' => 'Avis d\'enquête publique sur le PVAP du site patrimonial remarquable (Montélimar-Agglomération, 2026)',
                        'url' => 'https://www.montelimar-agglo.fr/download_file/20490/7213',
                    ],
                    [
                        'titre' => 'Arrêté n° 2026.03.20A ouvrant l\'enquête publique sur le PVAP (Montélimar-Agglomération)',
                        'url' => 'https://www.montelimar-agglo.fr/download_file/20491/7213',
                    ],
                    [
                        'titre' => 'Ravaler ou repeindre une façade : règles d\'urbanisme (Service-Public)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                    [
                        'titre' => 'Magazine municipal de Montélimar, septembre 2025',
                        'url' => 'https://www.montelimar.fr/wp-content/uploads/2025/08/mag-ville-septembre-2025-web.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Aides au ravalement à Montélimar',
                'html' => '<p>Le programme <strong>Rénov\'Habitat Montélimar 2023-2028</strong>, mené par la Ville et Montélimar-Agglomération dans le cadre d\'Action Cœur de Ville, comprend une « opération façade » en centre-ville. Le document de présentation mis en ligne par la Ville en juin 2026 indique une aide de 30 % du montant des travaux, plafonnée à 15 000 € de subvention, ou 40 % en cas d\'intérêt patrimonial. Ce barème figure dans la partie consacrée aux propriétaires bailleurs.</p><p>Selon le magazine municipal de septembre 2025, 214 dossiers ont été conseillés et 73 façades financées depuis 2020. Pour en bénéficier, il faut être dans un périmètre défini et respecter quelques critères. La Maison intercommunale des projets, à côté de l\'office de tourisme, renseigne sur ces aides avant le lancement des travaux.</p>',
                'sources' => [
                    [
                        'titre' => 'Opération Rénov\'Habitat Montélimar et opération façade, annexe 9.2 (Ville de Montélimar, 2026)',
                        'url' => 'https://www.montelimar.fr/wp-content/uploads/2026/06/annexe_9.2.pdf',
                    ],
                    [
                        'titre' => 'Magazine municipal de Montélimar, septembre 2025',
                        'url' => 'https://www.montelimar.fr/wp-content/uploads/2025/08/mag-ville-septembre-2025-web.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Montélimar',
                'html' => '<p>Montélimar est traversée par le Roubion et son affluent le Jabron, et bordée par le Rhône et son canal de dérivation. Les principaux risques naturels de la commune viennent des crues de ces trois cours d\'eau ; la dernière crue de très grande ampleur du Rhône date de 1856.</p><p>La ville fait partie du territoire à risque important d\'inondation (TRI) de Montélimar, pour lequel l\'État a cartographié les zones inondables du Rhône et du Roubion-Jabron. Un plan d\'exposition aux risques d\'inondation approuvé s\'applique aussi sur la commune. Si votre maison est proche d\'une de ces rivières, regardez ces cartes avant de reprendre un soubassement.</p><p>Dans la vallée du Rhône, le mistral souffle du nord. Ce vent sec peut dépasser 100 km/h en plaine et assèche l\'air : un enduit frais se pose de préférence hors des jours de fort vent.</p>',
                'sources' => [
                    [
                        'titre' => 'Montélimar, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mont%C3%A9limar',
                    ],
                    [
                        'titre' => 'TRI de Montélimar, cartographie des surfaces inondables, résumé non technique (DREAL, mai 2019)',
                        'url' => 'https://www.rhone-mediterranee.eaufrance.fr/sites/sierm/files/content/2019-12/TRI_MONTELIMAR_RESUME-20190523.pdf',
                    ],
                    [
                        'titre' => 'PER Montélimar, fiche PPR (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/26DDT20050007',
                    ],
                    [
                        'titre' => 'Mistral (vent), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mistral_(vent)',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'saint-paul-trois-chateaux' => [
        'type' => 'commune',
        'nom' => 'Saint-Paul-Trois-Châteaux',
        'dep' => '26',
        'cp' => '26130',
        'lat' => 44.3489,
        'lng' => 4.7617,
        'meta_description' => 'Saint-Paul-Trois-Châteaux : ravalement, enduits, nettoyage de façade et joints de pierre, du centre ancien aux maisons en pierre du Midi. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Saint-Paul-Trois-Châteaux. Ancien siège d\'un évêché, la ville garde un centre ancien bordé de restes de remparts autour de sa cathédrale romane. C\'est aussi une ville de pierre : les carrières voisines ont expédié des blocs jusqu\'à Lyon et Grenoble.',
        'sections' => [
            [
                'titre' => 'Le bâti à Saint-Paul-Trois-Châteaux : la pierre du Midi',
                'html' => '<p>Au sud de la ville, la colline est creusée de carrières de pierre blanche, fermées au début du XXe siècle. Partagées avec Saint-Restitut, elles exploitaient un banc d\'une vingtaine de mètres d\'épaisseur, la « pierre du midi ». Ouvertes dès l\'époque romaine, elles ont surtout produit au XIXe siècle et jusqu\'en 1914, pour la région mais aussi pour Lyon, Genève, Grenoble ou Marseille. La cathédrale de la ville est bâtie en pierre locale.</p><p>Ce banc n\'est pas homogène : sa dureté et son grain varient d\'un point à l\'autre des carrières. Sur une façade en pierre de taille, le mode de nettoyage et le mortier des joints se choisissent donc après avoir regardé la pierre de près.</p><p>Le centre ancien conserve des restes de remparts, dont la porte Notre-Dame du XIVe siècle, et de nombreux hôtels particuliers. Plusieurs façades sont protégées : celle de l\'ancien hôtel de Castellane, les façades et toitures de l\'hôtel Payan, et l\'hôtel de Bimard en entier.</p>',
                'sources' => [
                    [
                        'titre' => 'Journée aux carrières de Saint-Restitut, Maisons Paysannes de France Rhône-Alpes (2012)',
                        'url' => 'https://rhone-alpes.maisons-paysannes.org/wp-content/uploads/sites/22/2013/10/2012-10-13-sortie-St-Restitut.pdf',
                    ],
                    [
                        'titre' => 'Saint-Paul-Trois-Châteaux, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Saint-Paul-Trois-Ch%C3%A2teaux',
                    ],
                    [
                        'titre' => 'Porte Notre-Dame, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117057',
                    ],
                    [
                        'titre' => 'Hôtel de Castellane (ancien), base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117055',
                    ],
                    [
                        'titre' => 'Hôtel Payan, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00132815',
                    ],
                    [
                        'titre' => 'Hôtel de Bimard, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00132814',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Saint-Paul-Trois-Châteaux ?',
                'html' => '<p>La commune compte plusieurs édifices protégés au titre des monuments historiques, notamment l\'ancienne cathédrale, de style roman provençal, classée en 1840 ; la porte Notre-Dame ; les hôtels de Castellane, Payan et de Bimard ; l\'îlot de la tour Juiverie, inscrit en 2011 ; et une statue de la Vierge dans sa niche, rue Monseigneur-Sibourg.</p><p>Autour de ces monuments, la protection des abords s\'applique. En l\'absence de périmètre délimité, elle concerne les immeubles situés dans le champ de visibilité du monument et à moins de 500 mètres : les travaux qui modifient leur aspect extérieur demandent l\'accord de l\'Architecte des Bâtiments de France.</p><p>Hors de ces secteurs, un ravalement à l\'identique n\'exige pas de formalité, sauf délibération du conseil municipal soumettant les ravalements à déclaration préalable ; dès que la couleur ou le matériau change, il faut une déclaration préalable. Le PLU de la commune est publié sur le Géoportail de l\'urbanisme. Le service urbanisme de la mairie confirmera le régime qui s\'applique à votre adresse.</p>',
                'sources' => [
                    [
                        'titre' => 'Ancienne cathédrale, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117054',
                    ],
                    [
                        'titre' => 'Îlot de la Tour Juiverie, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA26000028',
                    ],
                    [
                        'titre' => 'Maison, rue Monseigneur-Sibourg, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117056',
                    ],
                    [
                        'titre' => 'Réaliser des travaux en abords d\'un monument historique, ministère de la Culture',
                        'url' => 'https://www.culture.gouv.fr/fr/Thematiques/Monuments-Sites/Interventions-demarches/Travaux-sur-un-objet-un-immeuble-un-espace/Realiser-des-travaux-en-abords-d-un-monument-historique',
                    ],
                    [
                        'titre' => 'Repeindre ou ravaler sa façade : quelle autorisation ? (service-public.gouv.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                    [
                        'titre' => 'PLU de Saint-Paul-Trois-Châteaux, Géoportail de l\'urbanisme',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/a65d0b3ba676bec6bafad9366dda4c2b',
                    ],
                ],
            ],
            [
                'titre' => 'Le mistral à Saint-Paul-Trois-Châteaux',
                'html' => '<p>La commune s\'étend dans la plaine de la basse vallée du Rhône, et le canal de Donzère-Mondragon borde son ouest. Météo-France explique que le mistral accélère dans le couloir rhodanien, le plus étroit entre Valence et Donzère, puis atteint sa puissance maximale un peu plus au sud. C\'est un vent sec, de secteur nord dans la vallée, souvent plus fort en hiver et au printemps.</p><p>Une chaux aérienne fait sa prise uniquement à l\'air, comme le rappelle la DRAC. Pour un enduit ou un badigeon à la chaux, les épisodes de vent sec entrent donc dans le calendrier du chantier.</p>',
                'sources' => [
                    [
                        'titre' => 'Saint-Paul-Trois-Châteaux, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Saint-Paul-Trois-Ch%C3%A2teaux',
                    ],
                    [
                        'titre' => 'Le mistral, vent régional, Météo-France',
                        'url' => 'https://meteofrance.com/actualites-et-dossiers/comprendre-la-meteo/le-mistral-vent-regional',
                    ],
                    [
                        'titre' => 'Fiche conseil n°8 : les enduits à la chaux, DRAC Auvergne-Rhône-Alpes',
                        'url' => 'https://www.culture.gouv.fr/Media/medias-creation-rapide/Fiche-n-8-Les-enduits-a-la-chaux',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'nyons' => [
        'type' => 'commune',
        'nom' => 'Nyons',
        'dep' => '26',
        'cp' => '26110',
        'lat' => 44.3585,
        'lng' => 5.1243,
        'meta_description' => 'Façadier à Nyons : ravalement, enduits à la chaux, nettoyage de façade et joints de pierre, Opération façade du centre historique. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Nyons. La vieille ville s\'étage sur l\'arête rocheuse du Maupas, au-dessus de l\'Eygues, avec le quartier des Forts, la place des Arcades et le pont roman. Jusqu\'au 30 juin 2027, la commune aide les propriétaires du centre historique à rénover leurs façades.',
        'sections' => [
            [
                'titre' => 'Le bâti à Nyons',
                'html' => '<p>Le centre historique s\'étend sur une arête rocheuse appelée le Maupas : c\'est l\'ancien quartier féodal des Grands et Petits Forts. La rue des Grands Forts, presque entièrement voûtée, longe le mur d\'enceinte ouest de la vieille ville ; deux tours de l\'ancienne enceinte y sont encore visibles. Plus bas, la place du Docteur-Bourdongle, dite place des Arcades, a été créée au XIVe siècle. La porte Saint-Jacques, qui y donne accès, est la dernière porte de l\'enceinte médiévale.</p><p>Le règlement de l\'Opération façade de la commune décrit bien ce que demande ce bâti ancien : matériaux traditionnels, reprise des enduits à la chaux, badigeon de lait de chaux, et pour les immeubles en pierre, restauration des pierres et de leurs joints. Il précise aussi que les murs en pierre ne doivent pas être isolés avec un isolant étanche de type polystyrène.</p>',
                'sources' => [
                    [
                        'titre' => 'Patrimoine urbain, ville de Nyons',
                        'url' => 'https://www.nyons.com/decouvrir-nyons/patrimoine/patrimoine-urbain/',
                    ],
                    [
                        'titre' => 'Règlement de l\'Opération façades de Nyons (2025-2027)',
                        'url' => 'https://www.nyons.com/wp-content/uploads/2026/03/reglement-application-operation-facades.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Nyons ?',
                'html' => '<p>Deux monuments historiques marquent le centre : le pont sur l\'Eygues, bâti entre 1341 et 1409 et classé en 1925, et le passage voûté de la rue des Grands-Forts avec ses écussons, inscrit en 1983. Dans les abords d\'un monument historique, les travaux qui changent l\'aspect extérieur d\'un immeuble passent par l\'accord de l\'Architecte des Bâtiments de France.</p><p>Le règlement de l\'Opération façade rappelle qu\'une réfection de façade qui modifie les matériaux ou la couleur est soumise au minimum à une déclaration préalable, instruite en deux mois lorsque l\'Architecte des Bâtiments de France est consulté. Un simple rafraîchissement à l\'identique, hors secteur protégé, en est dispensé, à moins que le conseil municipal n\'ait soumis les ravalements à déclaration préalable. Le PLU de Nyons est consultable sur le Géoportail de l\'urbanisme. Pour savoir si votre immeuble est dans les abords d\'un monument, interrogez le service urbanisme de la mairie.</p>',
                'sources' => [
                    [
                        'titre' => 'Pont sur l\'Eygues, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117004',
                    ],
                    [
                        'titre' => 'Château Vieux, passage voûté de la rue des Grands-Forts, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117003',
                    ],
                    [
                        'titre' => 'Réaliser des travaux en abords d\'un monument historique, ministère de la Culture',
                        'url' => 'https://www.culture.gouv.fr/fr/Thematiques/Monuments-Sites/Interventions-demarches/Travaux-sur-un-objet-un-immeuble-un-espace/Realiser-des-travaux-en-abords-d-un-monument-historique',
                    ],
                    [
                        'titre' => 'Règlement de l\'Opération façades de Nyons (2025-2027)',
                        'url' => 'https://www.nyons.com/wp-content/uploads/2026/03/reglement-application-operation-facades.pdf',
                    ],
                    [
                        'titre' => 'Repeindre ou ravaler sa façade : quelle autorisation ? (service-public.gouv.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                    [
                        'titre' => 'PLU de Nyons, Géoportail de l\'urbanisme',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/c5a09b713d1e79bdf766968fbe87036c',
                    ],
                ],
            ],
            [
                'titre' => 'Aides locales : l\'Opération façade de Nyons',
                'html' => '<p>La commune mène une <strong>Opération façade</strong> sur son centre historique du 1er avril 2025 au 30 juin 2027, en complément de l\'OPAH « Rénov+ » portée avec la communauté de communes. Elle associe un accompagnement technique gratuit par un architecte de SOLIHA Drôme et une aide financière.</p><ul><li>Taux : 30 % HT du montant des travaux retenus, plafonné à 3 000 € par bien.</li><li>Bonus de 500 € pour la dépose d\'une climatisation visible depuis l\'espace public, et de 500 € pour la rénovation d\'une porte ancienne.</li><li>Conditions : façade située dans le périmètre fixé par la commune, dernier ravalement achevé depuis plus de 15 ans, travaux confiés à un professionnel et non commencés au moment de la demande.</li><li>Exclus : les simples nettoyages sans remise en état et l\'isolation par l\'extérieur.</li></ul><p>Le règlement demande de transmettre au moins deux devis d\'artisans à SOLIHA. La subvention est versée après les travaux, sur factures acquittées et certificat de conformité.</p>',
                'sources' => [
                    [
                        'titre' => 'Opération façade, ville de Nyons',
                        'url' => 'https://www.nyons.com/vivre-nyons/habitat-et-environnement/urbanisme/operation-facade/',
                    ],
                    [
                        'titre' => 'Règlement de l\'Opération façades de Nyons (2025-2027)',
                        'url' => 'https://www.nyons.com/wp-content/uploads/2026/03/reglement-application-operation-facades.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'L\'Eygues et le risque d\'inondation à Nyons',
                'html' => '<p>Nyons est soumise aux crues de l\'Eygues et de ses affluents. Un plan de prévention du risque inondation (PPRi), approuvé le 3 octobre 2011, définit quatre zones : rouge, rouge hachurée pour les secteurs d\'aléa fort et moyen du centre urbain, jaune et verte. Le zonage et le règlement sont publiés par la préfecture de la Drôme et accessibles depuis le site de la ville.</p><p>Avant de reprendre un soubassement ou un pied de façade, vérifiez dans quelle zone se trouve votre immeuble : c\'est ce document qui fixe les règles des travaux en zone inondable.</p>',
                'sources' => [
                    [
                        'titre' => 'Risques naturels, ville de Nyons',
                        'url' => 'https://www.nyons.com/vivre-nyons/habitat-et-environnement/urbanisme/risques-naturels/',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'suze-la-rousse' => [
        'type' => 'commune',
        'nom' => 'Suze-la-Rousse',
        'dep' => '26',
        'cp' => '26790',
        'lat' => 44.2972,
        'lng' => 4.8516,
        'meta_description' => 'Suze-la-Rousse : ravalement, enduits, nettoyage de façade et joints de pierre pour les maisons du village fortifié et des bords du Lez. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Suze-la-Rousse. Le village s\'est agrandi par enceintes successives au pied d\'une forteresse médiévale, aujourd\'hui propriété du Département de la Drôme. Entre le château, la Grande-Rue et les bords du Lez, toutes les façades n\'appellent pas le même traitement.',
        'sections' => [
            [
                'titre' => 'Le bâti à Suze-la-Rousse',
                'html' => '<p>Le château s\'élève sur un promontoire rocheux. Le château primitif date du XIIe siècle ; il a été transformé au XVIe puis au XVIIIe siècle en grande demeure. Côté village, il montre des défenses sévères ; dans la cour d\'honneur, il dévoile au contraire des façades Renaissance. Le Département de la Drôme l\'a acquis en 1965.</p><p>Dans le bourg, plusieurs enceintes successives marquent les étapes de l\'agrandissement. La façade de l\'ancienne maison de ville, du XVe siècle, est classée monument historique depuis 1908. Sur une maison de la Grande-Rue, une statue de la Vierge dans sa niche est classée depuis 1983.</p><p>Sur ces maisons de village, un ravalement commence par un état des lieux : pierre apparente à rejointoyer, enduit ancien à reprendre, encadrement ou niche à préserver. On ne traite pas une façade du vieux bourg comme celle d\'une maison récente.</p>',
                'sources' => [
                    [
                        'titre' => 'Histoire du château de Suze-la-Rousse, Châteaux de la Drôme',
                        'url' => 'https://www.chateaudesuzelarousse.fr/le-chateau/histoire/',
                    ],
                    [
                        'titre' => 'Suze-la-Rousse, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Suze-la-Rousse',
                    ],
                    [
                        'titre' => 'Maison de Ville (ancienne), base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117073',
                    ],
                    [
                        'titre' => 'Maison, Grande-Rue, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117074',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Suze-la-Rousse ?',
                'html' => '<p>Plusieurs édifices sont protégés au titre des monuments historiques, notamment le château et son parc (classés en 1964), la façade de l\'ancienne maison de ville, la statue de la Grande-Rue, la chapelle Saint-Torquat des XIIe et XIIIe siècles, l\'ancienne chapelle funéraire des seigneurs de la Baume (1510) et l\'église Saint-Bach, inscrite en 1994. Dans les abords de ces monuments, une modification de l\'aspect extérieur d\'une maison demande l\'accord de l\'Architecte des Bâtiments de France.</p><p>Ailleurs, la règle nationale s\'applique : refaire sa façade sans changer ni la couleur ni les matériaux ne demande pas d\'autorisation, sauf en secteur protégé ou si le conseil municipal a imposé une déclaration préalable pour tout ravalement ; un changement d\'aspect passe par une déclaration préalable. Le plan local d\'urbanisme de Suze-la-Rousse est en ligne sur le Géoportail de l\'urbanisme. Le service urbanisme de la mairie vous dira si votre façade est concernée.</p>',
                'sources' => [
                    [
                        'titre' => 'Château et son parc, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117072',
                    ],
                    [
                        'titre' => 'Chapelle Saint-Torquat, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117070',
                    ],
                    [
                        'titre' => 'Chapelle funéraire des seigneurs de la Baume, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00117071',
                    ],
                    [
                        'titre' => 'Église Saint-Bach, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00132816',
                    ],
                    [
                        'titre' => 'Réaliser des travaux en abords d\'un monument historique, ministère de la Culture',
                        'url' => 'https://www.culture.gouv.fr/fr/Thematiques/Monuments-Sites/Interventions-demarches/Travaux-sur-un-objet-un-immeuble-un-espace/Realiser-des-travaux-en-abords-d-un-monument-historique',
                    ],
                    [
                        'titre' => 'Repeindre ou ravaler sa façade : quelle autorisation ? (service-public.gouv.fr)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                    [
                        'titre' => 'PLU de Suze-la-Rousse, Géoportail de l\'urbanisme',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/987a2edf26253b716ce85d803be5344e',
                    ],
                ],
            ],
            [
                'titre' => 'Le Lez, l\'Hérin et l\'humidité à Suze-la-Rousse',
                'html' => '<p>La commune est arrosée par le Lez et par l\'Hérin, et compte plusieurs canaux d\'irrigation. Un plan de prévention des risques naturels (PPRN) d\'inondation a été approuvé le 18 décembre 2006. Le jeu de données qui le publie est archivé : demandez à la mairie si ce plan est toujours en vigueur.</p><p>Si votre maison se trouve en zone inondable, faites le point sur ce plan avant de toucher au pied de façade. Sur un mur ancien exposé à l\'humidité, la chaux a un atout : elle laisse la maçonnerie respirer et transporter la vapeur d\'eau, alors que la DRAC juge préjudiciables aux maçonneries traditionnelles les enduits prêts à l\'emploi chargés en ciment.</p>',
                'sources' => [
                    [
                        'titre' => 'Suze-la-Rousse, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Suze-la-Rousse',
                    ],
                    [
                        'titre' => 'PPRN inondation de Suze-la-Rousse approuvé le 18/12/2006 (data.gouv.fr, DDT Drôme)',
                        'url' => 'https://www.data.gouv.fr/fr/datasets/pprn-inondation-commune-de-suze-la-rousse-26345-approuve-le-18-12-2006/',
                    ],
                    [
                        'titre' => 'Fiche conseil n°8 : les enduits à la chaux, DRAC Auvergne-Rhône-Alpes',
                        'url' => 'https://www.culture.gouv.fr/Media/medias-creation-rapide/Fiche-n-8-Les-enduits-a-la-chaux',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'grignan' => [
        'type' => 'commune',
        'nom' => 'Grignan',
        'dep' => '26',
        'cp' => '26230',
        'lat' => 44.4395,
        'lng' => 4.9032,
        'meta_description' => 'Ravalement, enduits à la chaux, nettoyage de façade et joints de pierre à Grignan, village du château de Madame de Sévigné. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Grignan. Le village s\'enroule au pied du château où Madame de Sévigné fit trois séjours, avec ses calades, ses portes fortifiées et ses hôtels particuliers. Grignan est doté d\'un site patrimonial remarquable, ce qui change la façon de préparer un ravalement.',
        'sections' => [
            [
                'titre' => 'Le bâti à Grignan',
                'html' => '<p>Le château domine le village. Il a été construit pour l\'essentiel au XVIe siècle (façade sud) et au XVIIe siècle (aile des Prélats), puis restauré au début du XXe siècle. En contrebas, la collégiale Saint-Sauveur date du XVIe siècle. La porte du Tricot, du XIIIe siècle, a été surélevée en 1600 pour recevoir une cloche et une horloge, d\'où son surnom de beffroi.</p><p>Les vieilles rues gardent des voûtes, des calades et les traces d\'une rue couverte du XVIe siècle qui longeait les remparts. Plusieurs hôtels particuliers ont des façades très travaillées : rue du Grand-Faubourg, la maison Flachère de Roustan, du XVIIIe siècle, a sa façade sur rue classée ; rue Saint-Sauveur, un hôtel à la façade reconstruite au XVIIIe siècle aligne de grandes fenêtres cintrées.</p><p>Le pays de Grignan avait ses propres carrières de pierre de taille, dans le Rouvergue, et ses murets de pierre sèche, montés sans mortier, sont en molasse ou en calcaire. Sur les maçonneries hourdées, c\'est-à-dire montées au mortier, on reprend joints et enduits à la chaux, un matériau dont la DRAC souligne la souplesse et le comportement proche de celui de la pierre.</p>',
                'sources' => [
                    [
                        'titre' => 'Château de Grignan, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00116961',
                    ],
                    [
                        'titre' => 'Ancienne collégiale Saint-Sauveur, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00116962',
                    ],
                    [
                        'titre' => 'Maison Flachère de Roustan, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00116964',
                    ],
                    [
                        'titre' => 'Grignan, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Grignan',
                    ],
                    [
                        'titre' => 'Fiche conseil n°8 : les enduits à la chaux, DRAC Auvergne-Rhône-Alpes',
                        'url' => 'https://www.culture.gouv.fr/Media/medias-creation-rapide/Fiche-n-8-Les-enduits-a-la-chaux',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Grignan ?',
                'html' => '<p>Grignan possède une aire de mise en valeur de l\'architecture et du patrimoine (AVAP), approuvée le 13 octobre 2016, qui vaut aujourd\'hui <strong>site patrimonial remarquable</strong>. Dans un tel site, les travaux qui modifient l\'état des parties extérieures d\'un immeuble sont soumis à une autorisation préalable, soumise à l\'accord de l\'Architecte des Bâtiments de France. Le règlement de l\'AVAP distingue plusieurs secteurs.</p><p>Plusieurs édifices sont en outre protégés au titre des monuments historiques : le château, inscrit en 1987, dont les façades, toitures et terrasse sont classées depuis 1993, ainsi que son mur sur la rue avec un portail du XVIIe siècle, inscrit dès 1947 ; la collégiale Saint-Sauveur, classée dès 1840 ; le beffroi ; la chapelle Saint-Vincent du cimetière ; le lavoir de la place du Mail ; la maison Flachère de Roustan et la statue de Madame de Sévigné, place Sévigné.</p><p>Le PLU de Grignan est consultable sur le Géoportail de l\'urbanisme. Pour connaître le secteur de votre maison et les prescriptions qui s\'y appliquent (enduits, teintes, menuiseries), adressez-vous au service urbanisme de la mairie avant de faire chiffrer les travaux.</p>',
                'sources' => [
                    [
                        'titre' => 'Décision de la MRAe du 12 décembre 2024 sur la modification n°2 de l\'AVAP valant SPR de Grignan',
                        'url' => 'https://www.mrae.developpement-durable.gouv.fr/IMG/pdf/20241212_dkaraxxx_spr_grignan_26_delibere.pdf',
                    ],
                    [
                        'titre' => 'Réaliser des travaux dans un site patrimonial remarquable, ministère de la Culture',
                        'url' => 'https://www.culture.gouv.fr/fr/Thematiques/Monuments-Sites/Interventions-demarches/Travaux-sur-un-objet-un-immeuble-un-espace/Realiser-des-travaux-dans-un-site-patrimonial-remarquable',
                    ],
                    [
                        'titre' => 'Beffroi, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00116959',
                    ],
                    [
                        'titre' => 'Chapelle du cimetière, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00116960',
                    ],
                    [
                        'titre' => 'Lavoir public, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00116963',
                    ],
                    [
                        'titre' => 'Statue de Madame de Sévigné, base Mérimée (POP)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA26000032',
                    ],
                    [
                        'titre' => 'PLU de Grignan, Géoportail de l\'urbanisme',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/document/by-id/5313aece70f9fafea5bc6f622346f133',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Grignan',
                'html' => '<p>Le Lez traverse la commune, et la Berre l\'arrose aussi. Grignan est concernée par le plan de prévention des risques d\'inondation du bassin versant du Lez, approuvé le 18 décembre 2006. Le village est par ailleurs très exposé au mistral : bien que situé dans la zone de l\'olivier, il ne le cultive pas traditionnellement, à cause de ce vent trop fort.</p><p>Un enduit extérieur sert justement à protéger le mur contre l\'humidité et contre la conjugaison du vent et de la pluie. Sur un village aussi venté, une façade dont l\'enduit est fissuré ou les joints creusés laisse l\'eau entrer : c\'est souvent le signe qu\'un ravalement s\'impose.</p>',
                'sources' => [
                    [
                        'titre' => 'Avis de la MRAe du 16 avril 2026 sur la mise en compatibilité du PLU de Grignan',
                        'url' => 'https://www.mrae.developpement-durable.gouv.fr/IMG/pdf/20260416-ac-4200-n11191-dpmec-plu-grignan-26vdelibereev2.pdf',
                    ],
                    [
                        'titre' => 'Grignan, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Grignan',
                    ],
                    [
                        'titre' => 'Fiche conseil n°8 : les enduits à la chaux, DRAC Auvergne-Rhône-Alpes',
                        'url' => 'https://www.culture.gouv.fr/Media/medias-creation-rapide/Fiche-n-8-Les-enduits-a-la-chaux',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'pont-saint-esprit' => [
        'type' => 'commune',
        'nom' => 'Pont-Saint-Esprit',
        'dep' => '30',
        'cp' => '30130',
        'lat' => 44.2518,
        'lng' => 4.6422,
        'meta_description' => 'Ravalement de façade à Pont-Saint-Esprit : enduits à la chaux, nettoyage doux de la pierre et joints, y compris dans le secteur sauvegardé. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Pont-Saint-Esprit. La ville est située sur la rive droite du Rhône, à la confluence avec l\'Ardèche ; son pont sur le fleuve a été construit entre 1265 et 1309. Son centre ancien est couvert par un plan de sauvegarde et de mise en valeur, qui fixe des règles précises pour les façades.',
        'sections' => [
            [
                'titre' => 'Le bâti à Pont-Saint-Esprit',
                'html' => '<p>Le centre ancien réunit notamment ces monuments historiques : la maison des Chevaliers (hôtel de Piolenc), bâtie du XIIe au XVIe siècle et classée en 1992, l\'ancienne citadelle, l\'ancien hôtel de Lisleroy, la Maison du Roi, ou encore l\'escalier monumental des quais du Rhône et de la place Saint-Pierre.</p><p>Le règlement du plan de sauvegarde résume ce bâti : l\'esprit du lieu tient à l\'homogénéité du paysage urbain, dont la pierre et l\'enduit sont le principal support. On y trouve des façades en pierre de taille, posée par assises et parfois presque à joints vifs. Les murs en moellons, faits de petites pierres peu ou pas taillées, sont destinés à être protégés par un enduit.</p><p>Un ravalement doit donc distinguer les deux : garder la pierre de taille apparente et saine, et refaire proprement les enduits des parties en moellons.</p>',
                'sources' => [
                    [
                        'titre' => 'Monuments historiques de Pont-Saint-Esprit (Monumentum)',
                        'url' => 'https://monumentum.fr/commune/30202/pont-saint-esprit',
                    ],
                    [
                        'titre' => 'Hôtel de Piolenc, dit maison des Chevaliers, notice Mérimée PA00103165 (POP, ministère de la Culture)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00103165',
                    ],
                    [
                        'titre' => 'Règlement du PSMV de Pont-Saint-Esprit (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/api/document/347ef7c5faba3eee289a007302e404c7/files/30202_reglement_20200302.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Pont-Saint-Esprit ?',
                'html' => '<p>Un secteur sauvegardé a été créé par arrêté préfectoral du 1er juillet 2013 sur environ 50 hectares et 900 parcelles. Son <strong>plan de sauvegarde et de mise en valeur</strong> (PSMV) a été approuvé par arrêté préfectoral du 2 mars 2020. Un ravalement dans ce site patrimonial remarquable passe par une déclaration préalable.</p><p>Le règlement du PSMV est très précis sur les façades :</p><ul><li>pour réparer, seules les pierres calcaires du pays (Tavel, etc.) ou de caractéristiques conformes à l\'existant sont admises ;</li><li>la pierre de taille faite pour rester apparente ne doit être ni enduite ni peinte ;</li><li>le nettoyage reste doux : sablage, ponçage au disque et « mise à blanc » de la pierre sont interdits ;</li><li>joints et enduits se font au mortier de chaux naturelle ; le ciment est exclu, sauf enduit sur parpaing ou béton, et l\'enduit « tyrolien » est interdit ;</li><li>l\'isolation par l\'extérieur est interdite, sauf pour certains immeubles en matériaux modernes.</li></ul><p>Avant de lancer un chantier, faites confirmer par le service urbanisme de la mairie les prescriptions qui visent votre immeuble.</p>',
                'sources' => [
                    [
                        'titre' => 'Arrêté préfectoral du 2 mars 2020 portant approbation du PSMV de Pont-Saint-Esprit (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/api/document/347ef7c5faba3eee289a007302e404c7/files/30202_20200302_delib_approbation_E_20200302.pdf',
                    ],
                    [
                        'titre' => 'Règlement du PSMV de Pont-Saint-Esprit (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/api/document/347ef7c5faba3eee289a007302e404c7/files/30202_reglement_20200302.pdf',
                    ],
                    [
                        'titre' => 'Pont-Saint-Esprit : l\'étude du secteur sauvegardé a démarré (Objectif Gard, 2014)',
                        'url' => 'https://www.objectifsud.fr/actualites/pont-saint-esprit-letude-du-secteur-sauvegarde-a-demarre-78212.php',
                    ],
                    [
                        'titre' => 'Ravaler ou repeindre une façade : règles d\'urbanisme (Service-Public)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Pont-Saint-Esprit',
                'html' => '<p>Entre le Rhône et l\'Ardèche, la commune est exposée aux crues des deux cours d\'eau. Géorisques recense pour elle deux plans des surfaces submersibles approuvés, celui de l\'Ardèche et celui du Rhône amont, ainsi qu\'un plan de prévention « Confluence Rhône-Ardèche » prescrit. La commune a déjà été reconnue en état de catastrophe naturelle pour des inondations.</p><p>Le pont médiéval porte lui-même la trace de ce fleuve puissant : des arcades de dégagement ont été ouvertes au-dessus des arches pour mieux évacuer les hautes eaux.</p><p>Le mistral, de secteur nord dans la vallée du Rhône, est un vent sec et souvent violent. Sur une pierre fraîchement nettoyée ou un enduit neuf à la chaux, on choisit de préférence une période calme.</p>',
                'sources' => [
                    [
                        'titre' => 'PSS Ardèche, fiche PPR (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/30DDTM20130131',
                    ],
                    [
                        'titre' => 'PSS Rhône amont, fiche PPR (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/30DDTM20130132',
                    ],
                    [
                        'titre' => 'Confluence Rhône-Ardèche, fiche PPR (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/30DDTM20130133',
                    ],
                    [
                        'titre' => 'Pont-Saint-Esprit, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Pont-Saint-Esprit',
                    ],
                    [
                        'titre' => 'Mistral (vent), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mistral_(vent)',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'bagnols-sur-ceze' => [
        'type' => 'commune',
        'nom' => 'Bagnols-sur-Cèze',
        'dep' => '30',
        'cp' => '30200',
        'lat' => 44.1622,
        'lng' => 4.6244,
        'meta_description' => 'Façadier à Bagnols-sur-Cèze : ravalement, enduits et badigeons à la chaux, nettoyage et joints de pierre dans le centre ancien. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Bagnols-sur-Cèze. La ville, au bord de la Cèze dans la basse vallée du Rhône, a gardé un vieux centre aux hôtels particuliers et aux façades d\'époque classique. Ce centre est couvert par un site patrimonial remarquable, dont le règlement encadre les façades.',
        'sections' => [
            [
                'titre' => 'Le bâti à Bagnols-sur-Cèze',
                'html' => '<p>Au centre de la vieille ville, une place à arcades, l\'ancienne place du Marché, est bordée de plusieurs hôtels particuliers, dont l\'hôtel de Luynes et l\'hôtel Madier. Tout près, la tour de l\'Horloge, vestige médiéval, est inscrite aux monuments historiques depuis 1939, comme la façade de la mairie, place Auguste-Mallet. L\'hôtel de la Gorce est inscrit depuis 1949, et une villa de la cité du Bosquet depuis 2014.</p><p>Le règlement de protection du centre distingue deux familles de murs. Les parties en pierre de taille restent apparentes, et la pierre est nettoyée avant d\'être rejointoyée. Les maçonneries en moellons de tout-venant sont, elles, enduites et non rejointoyées. Le même document rappelle que la plupart des façades étaient finies par des badigeons de chaux.</p>',
                'sources' => [
                    [
                        'titre' => 'Bagnols-sur-Cèze, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Bagnols-sur-C%C3%A8ze',
                    ],
                    [
                        'titre' => 'Tour dite de l\'Horloge, notice Mérimée PA00102972 (POP, ministère de la Culture)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00102972',
                    ],
                    [
                        'titre' => 'Mairie de Bagnols-sur-Cèze, notice Mérimée PA00102969 (POP, ministère de la Culture)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00102969',
                    ],
                    [
                        'titre' => 'Règlement de la ZPPAUP, devenue site patrimonial remarquable (Ville de Bagnols-sur-Cèze)',
                        'url' => 'https://www.bagnolssurceze.fr/wp-content/uploads/2024/03/reglement_spr.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Bagnols-sur-Cèze ?',
                'html' => '<p>Le centre ancien était protégé par une zone de protection du patrimoine architectural, urbain et paysager (ZPPAUP). La loi du 7 juillet 2016 l\'a transformée en <strong>site patrimonial remarquable</strong>, et la mairie publie son règlement en ligne. Dans un tel secteur, même un ravalement à l\'identique demande une déclaration préalable. La Ville le rappelle d\'ailleurs dans ses documents : les travaux qui modifient une façade passent par une déclaration préalable ou un permis de construire.</p><p>Ce règlement, rédigé en 2006 et modifié en 2007, fixe l\'esprit des travaux :</p><ul><li>en restauration, des liants à la chaux naturelle ; le ciment est réservé aux édifices récents, de la fin du XIXe ou du XXe siècle ;</li><li>des enduits qui retrouvent la couleur des enduits anciens faits avec des sables locaux, de préférence préparés sur le chantier et posés à la main ;</li><li>des badigeons à la chaux naturelle, la peinture minérale au silicate étant admise et les peintures à base de résine écartées ;</li><li>pas d\'isolation thermique par l\'extérieur sur les édifices restaurés.</li></ul><p>Le PLU s\'ajoute à ces règles. Le service urbanisme de la mairie vous indique ce qui s\'applique à votre adresse.</p>',
                'sources' => [
                    [
                        'titre' => 'ZPPAUP et SPR (Ville de Bagnols-sur-Cèze)',
                        'url' => 'https://www.bagnolssurceze.fr/urbanisme/zppaup-et-spr/',
                    ],
                    [
                        'titre' => 'Règlement de la ZPPAUP, devenue site patrimonial remarquable (Ville de Bagnols-sur-Cèze)',
                        'url' => 'https://www.bagnolssurceze.fr/wp-content/uploads/2024/03/reglement_spr.pdf',
                    ],
                    [
                        'titre' => 'Formulaire et règlement de l\'aide à la rénovation des façades (Ville de Bagnols-sur-Cèze)',
                        'url' => 'https://www.bagnolssurceze.fr/wp-content/uploads/2024/03/2022-11-154_Annexe_Demande_de_subvention_renovation_des_facades.pdf',
                    ],
                    [
                        'titre' => 'Ravaler ou repeindre une façade : règles d\'urbanisme (Service-Public)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Bagnols-sur-Cèze',
                'html' => '<p>La Cèze s\'étire sur près de 70 km depuis le mont Lozère avant de rejoindre le Rhône. Son bassin réagit vite et fort aux grosses pluies. Les crues les plus marquantes de l\'histoire récente sont celles de septembre 1958 et des 8 et 9 septembre 2002 ; en 2002, la rivière a même court-circuité son large méandre en aval du pont de la RN86.</p><p>La commune dispose d\'un PPRi communal approuvé, qui retient comme référence la crue de septembre 2002. Son zonage, consultable sur Géorisques, indique si votre maison est en zone inondable.</p><p>Le mistral souffle du nord dans la vallée du Rhône ; c\'est un vent sec qui assèche l\'air. Pour un enduit ou un badigeon neuf, mieux vaut choisir des jours sans grand vent.</p>',
                'sources' => [
                    [
                        'titre' => 'PPRi de Bagnols-sur-Cèze, rapport de présentation (DDTM du Gard)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/30DDTM20140028/document/7ecdf713-135f-458c-bff2-adfc8b096875',
                    ],
                    [
                        'titre' => 'PPRi de Bagnols-sur-Cèze, résumé non technique (DDTM du Gard)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/30DDTM20140028/document/478a53ed-b743-441d-b569-c99a168dd571',
                    ],
                    [
                        'titre' => 'PPRi communal de Bagnols-sur-Cèze, fiche PPR (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/30DDTM20140028',
                    ],
                    [
                        'titre' => 'Mistral (vent), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mistral_(vent)',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'laudun-l-ardoise' => [
        'type' => 'commune',
        'nom' => 'Laudun-l\'Ardoise',
        'dep' => '30',
        'cp' => '30290',
        'lat' => 44.1051,
        'lng' => 4.6615,
        'meta_description' => 'Ravalement de façade à Laudun-l\'Ardoise : enduits, nettoyage de façade et joints de pierre, au vieux village de Laudun comme à L\'Ardoise. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Laudun-l\'Ardoise. La commune réunit deux villages : Laudun, dominé par le plateau du Camp de César, et L\'Ardoise, au bord du Rhône. Le bourg ancien de Laudun conserve des demeures aux façades de style Renaissance.',
        'sections' => [
            [
                'titre' => 'Le bâti à Laudun-l\'Ardoise',
                'html' => '<p>Le premier habitat se trouvait sur le plateau du Camp de César, une ville antique de 18 hectares qui domine le couloir rhodanien. Le bourg s\'est ensuite développé vers la plaine. Au XVIe siècle, on y a bâti des demeures aux intéressantes façades de style Renaissance.</p><p>L\'église gothique Notre-Dame-la-Neuve, de la première moitié du XIVe siècle, est inscrite aux monuments historiques depuis le 10 décembre 2021. Dans la vallée de la Tave, le château de Lascours, élevé pour l\'essentiel de 1572 à 1590 pour le maréchal de Joyeuse, est lui aussi protégé ; sa notice signale une terrasse à boulevards et bastions très rare en Languedoc.</p><p>L\'Ardoise a une autre histoire : depuis les années 1950, c\'est un pôle industriel, notamment sidérurgique.</p>',
                'sources' => [
                    [
                        'titre' => 'Laudun-l\'Ardoise, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Laudun-l%27Ardoise',
                    ],
                    [
                        'titre' => 'Église Notre-Dame-la-Neuve, notice Mérimée PA30000139 (POP, ministère de la Culture)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA30000139',
                    ],
                    [
                        'titre' => 'Château de Lascours, notice Mérimée PA00103066 (POP, ministère de la Culture)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00103066',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Laudun-l\'Ardoise ?',
                'html' => '<p>Un simple entretien avec les mêmes couleurs et les mêmes matériaux est en général dispensé de formalité. Une déclaration préalable devient nécessaire dans un secteur protégé, comme les abords d\'un monument historique, ou si le conseil municipal a décidé de soumettre les ravalements à déclaration préalable. Notre-Dame-la-Neuve et le château de Lascours sont protégés au titre des monuments historiques : vérifiez si votre maison se trouve dans leurs abords.</p><p>Le PLU en vigueur, dont le règlement a été mis à jour en 2024, fixe aussi des règles d\'aspect. Dans sa zone Ua :</p><ul><li>un ravalement respecte les caractéristiques architecturales et techniques propres de la façade ;</li><li>seuls les appareillages réguliers, en moellons ou en pierre de taille, restent apparents, avec un joint beurré au nu du parement ;</li><li>les façades à bandeaux ou à encadrements saillants sont le plus souvent destinées à rester enduites ;</li><li>les fenêtres à encadrement de pierre taillée sont conservées et, au besoin, restaurées.</li></ul><p>Le service urbanisme de la mairie confirme les règles de votre parcelle.</p>',
                'sources' => [
                    [
                        'titre' => 'Ravaler ou repeindre une façade : règles d\'urbanisme (Service-Public)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                    [
                        'titre' => 'Monuments historiques de Laudun-l\'Ardoise (Monumentum)',
                        'url' => 'https://monumentum.fr/commune/30141/laudun-l-ardoise',
                    ],
                    [
                        'titre' => 'Règlement du PLU de Laudun-l\'Ardoise (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/api/document/496e03f25187cf8fc656d898691f1e57/files/30141_reglement_20240625.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Laudun-l\'Ardoise',
                'html' => '<p>La commune est drainée par le Rhône, la Cèze, la Tave et le Nizon. La Tave rejoint la Cèze à hauteur de Codolet et de Laudun-l\'Ardoise, puis la Cèze se jette dans le Rhône environ 1 km plus loin, en aval du barrage de Caderousse.</p><p>Le PPRi de Laudun-l\'Ardoise, approuvé, retient pour le Rhône la crue de mai 1856 modélisée dans les conditions actuelles d\'écoulement ; la Cèze et la Tave ont fait l\'objet d\'une étude hydraulique propre. Le rapport rappelle que l\'événement de septembre 2002 a montré la vulnérabilité de certains secteurs urbanisés du bassin. Le zonage indique si votre maison est concernée.</p><p>Le climat est méditerranéen : étés chauds et secs, pluies intenses concentrées à l\'automne lors des épisodes cévenols. S\'y ajoute le mistral, vent du nord sec et souvent violent dans la vallée du Rhône.</p>',
                'sources' => [
                    [
                        'titre' => 'PPRi de Laudun-l\'Ardoise et des communes de la Cèze aval et de la Tave, rapport de présentation',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/api/document/496e03f25187cf8fc656d898691f1e57/files/30141_Rapport_presentation_PPRi_20220722.pdf',
                    ],
                    [
                        'titre' => 'PPRi Laudun-l\'Ardoise, fiche PPR (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/30DDTM20180003',
                    ],
                    [
                        'titre' => 'Laudun-l\'Ardoise, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Laudun-l%27Ardoise',
                    ],
                    [
                        'titre' => 'Mistral (vent), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mistral_(vent)',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'roquemaure' => [
        'type' => 'commune',
        'nom' => 'Roquemaure',
        'dep' => '30',
        'cp' => '30150',
        'lat' => 44.0443,
        'lng' => 4.7598,
        'meta_description' => 'Façadier à Roquemaure : ravalement, enduits colorés par leurs sables, nettoyage de façade et joints de pierre dans le centre historique. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Roquemaure. Sur la rive droite du Rhône, la commune compte cinq édifices protégés au titre des monuments historiques. Son centre historique, dense et continu le long des rues, garde une architecture traditionnelle.',
        'sections' => [
            [
                'titre' => 'Le bâti à Roquemaure',
                'html' => '<p>Le PLU décrit le centre historique comme un tissu bâti dense et continu le long des voies, avec une architecture traditionnelle. Cinq édifices de la commune sont protégés au titre des monuments historiques : l\'ancien château, la tour carrée, l\'hôtel de ville, la maison du Cardinal et la collégiale Saint-Jean-Baptiste.</p><p>La collégiale, de style gothique provençal, date du XIVe siècle ; elle est inscrite depuis 1997. La maison du Cardinal, du XVIe siècle, doit son nom au cardinal Bertrand de Poget ; sa façade et sa toiture sont inscrites depuis 1949. Ses étages sont percés de fenêtres à croisées et à meneaux, et une tour d\'escalier polygonale s\'en détache.</p><p>Sur ce bâti ancien, un ravalement respecte les décors : le PLU interdit de détruire ou de recouvrir une sculpture ou une ornementation ancienne de façade qui présente un intérêt.</p>',
                'sources' => [
                    [
                        'titre' => 'Règlement du PLU de Roquemaure (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/api/document/ebd0b88ac2d201ca2808d83c362c4f25/files/30221_reglement_20230215.pdf',
                    ],
                    [
                        'titre' => 'Monuments historiques de Roquemaure (Monumentum)',
                        'url' => 'https://monumentum.fr/commune/30221/roquemaure',
                    ],
                    [
                        'titre' => 'Église collégiale Saint-Jean-Baptiste, notice Mérimée PA30000007 (POP, ministère de la Culture)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA30000007',
                    ],
                    [
                        'titre' => 'Maison du Cardinal, notice Mérimée PA00103186 (POP, ministère de la Culture)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00103186',
                    ],
                    [
                        'titre' => 'Roquemaure (Gard), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Roquemaure_(Gard)',
                    ],
                    [
                        'titre' => 'Liste des monuments historiques du Gard, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Liste_des_monuments_historiques_du_Gard',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Roquemaure ?',
                'html' => '<p>L\'entretien d\'une façade avec la même couleur et les mêmes matériaux échappe en général aux formalités d\'urbanisme, sauf si le conseil municipal a décidé de soumettre les ravalements à déclaration préalable. Ce n\'est plus le cas dans un secteur protégé, comme les abords d\'un monument historique : une déclaration préalable est alors exigée. Avec cinq monuments protégés sur la commune, de nombreuses maisons anciennes peuvent être concernées.</p><p>Dans la zone UA du PLU, qui correspond au centre historique, le règlement précise :</p><ul><li>la couleur des façades vient de préférence de la coloration naturelle de l\'enduit, selon les sables et les liants employés ;</li><li>les maçonneries crépies sont talochées ;</li><li>les faux joints d\'appareil et les placages de fausse pierre ou de fausse brique sont interdits ;</li><li>aucun matériau fait pour être recouvert, comme le parpaing ou la brique creuse, ne reste à nu ;</li><li>enduits et menuiseries s\'inspirent de la simplicité et des couleurs des édifices voisins.</li></ul><p>Le service urbanisme de la mairie confirme les règles applicables à votre maison avant le dépôt du dossier.</p>',
                'sources' => [
                    [
                        'titre' => 'Ravaler ou repeindre une façade : règles d\'urbanisme (Service-Public)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                    [
                        'titre' => 'Règlement du PLU de Roquemaure (Géoportail de l\'urbanisme)',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/api/document/ebd0b88ac2d201ca2808d83c362c4f25/files/30221_reglement_20230215.pdf',
                    ],
                    [
                        'titre' => 'Liste des monuments historiques du Gard, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Liste_des_monuments_historiques_du_Gard',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Roquemaure',
                'html' => '<p>La plaine de Roquemaure est protégée des crues du Rhône par les digues de la Compagnie nationale du Rhône. La note de présentation du plan de prévention Rhône-Cèze-Tave indique que l\'agglomération est à l\'abri des crues centennales du fleuve. Elle reste en revanche exposée au ruissellement pluvial et aux débordements du ruisseau du Truel : en juillet 1991, de fortes pluies ont inondé une partie de l\'agglomération.</p><p>Le PPRi Rhône-Cèze-Tave et le plan des surfaces submersibles du Rhône amont s\'appliquent à la commune ; leurs cartes sont consultables sur Géorisques.</p><p>Le mistral, vent du nord dans la vallée du Rhône, souffle souvent fort et sec, et s\'accompagne en général d\'un temps très ensoleillé. Ce sont deux éléments à prendre en compte pour programmer un ravalement.</p>',
                'sources' => [
                    [
                        'titre' => 'PPR Rhône-Cèze-Tave, note de présentation, dossier d\'approbation (DDE du Gard)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/30DDTM20130129/document/075a3e6f-6b2b-465a-8560-fef0f6e39722',
                    ],
                    [
                        'titre' => 'PPRi Rhône-Cèze-Tave, fiche PPR (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/30DDTM20130129',
                    ],
                    [
                        'titre' => 'PSS Rhône amont, fiche PPR (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/30DDTM20130132',
                    ],
                    [
                        'titre' => 'Mistral (vent), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mistral_(vent)',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'les-angles' => [
        'type' => 'commune',
        'nom' => 'Les Angles',
        'dep' => '30',
        'cp' => '30133',
        'lat' => 43.9414,
        'lng' => 4.7563,
        'meta_description' => 'Ravalement de façade aux Angles (Gard) : enduit à la chaux pour le vieux village, nettoyage de façade et joints de pierre. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre aux Angles. La commune occupe un plateau qui domine le Rhône, face à Avignon. Elle réunit un vieux village de maisons en pierre aux ruelles étroites et des quartiers plus récents, tournés vers Avignon.',
        'sections' => [
            [
                'titre' => 'Le bâti aux Angles',
                'html' => '<p>Les Angles se partagent en deux. En haut, le <strong>village perché</strong>, choisi au XIVe siècle pour mieux se défendre, aligne ses maisons en pierre le long de ruelles étroites. Plus bas, au-dessus d\'Avignon, s\'étendent des quartiers récents d\'habitat et d\'activités. En 2018, près de deux logements sur trois (62,7 %) étaient des maisons individuelles.</p><p>Sur une maison ancienne en moellons, les fiches conseil de la DRAC Occitanie et des CAUE recommandent un <strong>enduit à la chaux naturelle</strong>, posé à la main en trois couches : gobetis, corps d\'enduit, finition. Assez souple pour suivre les mouvements du mur, il laisse passer la vapeur d\'eau. Un enduit ciment, rigide et étanche, enferme au contraire l\'humidité dans la maçonnerie.</p><p>La même fiche le rappelle : selon son état, l\'enduit peut être nettoyé, réparé ou repris ponctuellement, sans décroûtage complet.</p>',
                'sources' => [
                    [
                        'titre' => 'Les Angles (Gard), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Les_Angles_(Gard)',
                    ],
                    [
                        'titre' => 'Fiche conseil centre ancien n° 1 : les façades enduites (DRAC Occitanie et CAUE d\'Occitanie)',
                        'url' => 'https://culture.gouv.fr/Media/Medias-creation-rapide/1-Facades-enduites',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade aux Angles ?',
                'html' => '<p>Le vieux village abrite un monument historique : les <strong>murs d\'enceinte, la tour carrée et l\'église du presbytère</strong>, classés par arrêté du 31 octobre 1912. Le presbytère occupe un ancien fortin du début du XIVe siècle, pris et pillé en 1369, puis réparé.</p><p>Dans les abords d\'un monument historique, c\'est-à-dire, faute de périmètre délimité, dans son champ de visibilité à moins de 500 mètres, les travaux qui modifient l\'aspect extérieur d\'un immeuble demandent l\'accord de l\'architecte des Bâtiments de France. Hors de ces abords, un ravalement relève en règle générale d\'une déclaration préalable en mairie.</p><p>La commune a un plan local d\'urbanisme (PLU), publié sur le Géoportail de l\'urbanisme. En 2023, Villeneuve-lès-Avignon a aussi voté une étude pour étendre son site patrimonial remarquable jusqu\'aux Angles, avec l\'accord de la commune. Avant de déposer votre dossier, demandez au service urbanisme de la mairie où en est ce projet et quelles règles s\'appliquent à votre adresse.</p>',
                'sources' => [
                    [
                        'titre' => 'Murs d\'enceinte, tour carrée et église du presbytère, base Mérimée PA00102956',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00102956',
                    ],
                    [
                        'titre' => 'Réaliser des travaux en abords d\'un monument historique, ministère de la Culture',
                        'url' => 'https://www.culture.gouv.fr/Thematiques/Monuments-Sites/Interventions-demarches/Realiser-des-travaux-en-abords-d-un-monument-historique',
                    ],
                    [
                        'titre' => 'Fiche conseil centre ancien n° 1 : les façades enduites (DRAC Occitanie et CAUE d\'Occitanie)',
                        'url' => 'https://culture.gouv.fr/Media/Medias-creation-rapide/1-Facades-enduites',
                    ],
                    [
                        'titre' => 'Carte des documents d\'urbanisme, Géoportail de l\'urbanisme',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/map/',
                    ],
                    [
                        'titre' => 'Villeneuve-lez-Avignon : le périmètre Site patrimonial remarquable pourrait être étendu aux Angles, Objectif Gard (2023)',
                        'url' => 'https://www.objectifsud.fr/patrimoine/villeneuve-lez-avignon-le-perimetre-site-patrimonial-remarquable-pourrait-etre-etendu-aux-angles-116107.php',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition aux Angles',
                'html' => '<p>Le climat est méditerranéen, avec un été chaud et sec. Les Angles font partie du territoire à risque important d\'inondation (TRI) d\'Avignon. Géorisques recense des arrêtés de catastrophe naturelle pour inondations et coulées de boue de 1982 à octobre 2026, et pour sécheresse en 2017, 2019 et 2023.</p><p>Ces deux phénomènes marquent les murs. Lors des sécheresses, le retrait des sols argileux se traduit surtout par des <strong>fissures en façade</strong>, souvent obliques et passant par les ouvertures. Un mur ancien qui a pris l\'eau doit pouvoir sécher : l\'enduit à la chaux le permet, l\'enduit ciment non.</p><p>Dans les deux cas, la fiche conseil de la DRAC Occitanie demande de régler d\'abord les désordres de structure et d\'humidité avant de refaire un enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'Les Angles (Gard), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Les_Angles_(Gard)',
                    ],
                    [
                        'titre' => 'Risques de la commune (Les Angles), Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=30011',
                    ],
                    [
                        'titre' => 'Dossier expert sur le retrait-gonflement des argiles, Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/risques/retrait-gonflement-des-argiles',
                    ],
                    [
                        'titre' => 'Fiche conseil centre ancien n° 1 : les façades enduites (DRAC Occitanie et CAUE d\'Occitanie)',
                        'url' => 'https://culture.gouv.fr/Media/Medias-creation-rapide/1-Facades-enduites',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'villeneuve-les-avignon' => [
        'type' => 'commune',
        'nom' => 'Villeneuve-lès-Avignon',
        'dep' => '30',
        'cp' => '30400',
        'lat' => 43.9776,
        'lng' => 4.792,
        'meta_description' => 'Ravalement de façade à Villeneuve-lès-Avignon : enduits à la chaux, nettoyage et joints de pierre en site patrimonial remarquable. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Villeneuve-lès-Avignon. La ville fait face à Avignon, sur la rive droite du Rhône, au pied du mont Andaon. Son centre garde la trace des palais de cardinaux bâtis au XIVe siècle, quand la papauté siégeait à Avignon.',
        'sections' => [
            [
                'titre' => 'Le bâti à Villeneuve-lès-Avignon',
                'html' => '<p>Après l\'installation de la papauté à Avignon en 1316, quatorze palais sont construits à Villeneuve, souvent pour des cardinaux. Il en subsiste des éléments dans la ville : la tour et les ailes adjacentes de l\'ancien <strong>palais du cardinal de Giffon</strong>, bâti vers 1380, ou l\'<strong>hôtel Pierre de Luxembourg</strong>, reconstruit au XVIIe siècle sur l\'emplacement de la résidence du cardinal de Montirac.</p><p>Dans un centre ancien comme celui-ci, les fiches conseil de la DRAC Occitanie et des CAUE rappellent que la plupart des façades sont enduites, le plus souvent à la chaux naturelle. Cet enduit protège les murs de moellons sans bloquer la vapeur d\'eau. Avant de tout décroûter, on regarde si l\'ancien enduit peut être nettoyé ou repris par endroits. Des échantillons posés sur le mur servent ensuite à valider la finition et la teinte.</p>',
                'sources' => [
                    [
                        'titre' => 'Villeneuve-lès-Avignon, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Villeneuve-l%C3%A8s-Avignon',
                    ],
                    [
                        'titre' => 'Ancien palais du cardinal de Giffon, base Mérimée PA00103320',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00103320',
                    ],
                    [
                        'titre' => 'Hôtel Pierre de Luxembourg, base Mérimée PA00103309',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00103309',
                    ],
                    [
                        'titre' => 'Fiche conseil centre ancien n° 1 : les façades enduites (DRAC Occitanie et CAUE d\'Occitanie)',
                        'url' => 'https://culture.gouv.fr/Media/Medias-creation-rapide/1-Facades-enduites',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Villeneuve-lès-Avignon ?',
                'html' => '<p>Une partie de la commune est classée en <strong>site patrimonial remarquable</strong> (SPR). La ville compte aussi des monuments historiques, notamment :</p><ul><li>la <strong>tour Philippe-le-Bel</strong>, élevée par le roi au bout du pont après le traité de paréage de 1292, classée sur la liste de 1862 ;</li><li>la <strong>chartreuse du Val-de-Bénédiction</strong>, fondée par le pape Innocent VI en 1356, protégée par étapes de 1862 à 1939 ;</li><li>le <strong>fort Saint-André</strong>, sur le mont Andaon, classé à partir de 1903.</li></ul><p>Dans un SPR, les travaux qui touchent aux parties extérieures d\'un immeuble demandent une autorisation préalable, soumise à l\'accord de l\'architecte des Bâtiments de France. Il en va de même dans les abords d\'un monument historique. La demande se dépose en mairie.</p><p>En 2023, le conseil municipal a voté une étude pour étendre le SPR jusqu\'aux Angles. La commune a aussi un plan local d\'urbanisme, publié sur le Géoportail de l\'urbanisme. Avant tout ravalement, le service urbanisme de la mairie vous dira quel régime s\'applique à votre rue.</p>',
                'sources' => [
                    [
                        'titre' => 'Gard : sites patrimoniaux remarquables, dix ans après, quel bilan ?, Objectif Gard (2026)',
                        'url' => 'https://www.objectifsud.fr/patrimoine/gard-sites-patrimoniaux-remarquables-dix-ans-apres-quel-bilan-163466.php',
                    ],
                    [
                        'titre' => 'Villeneuve-lès-Avignon, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Villeneuve-l%C3%A8s-Avignon',
                    ],
                    [
                        'titre' => 'Tour dite de Philippe le Bel, base Mérimée PA00103322',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00103322',
                    ],
                    [
                        'titre' => 'Ancienne chartreuse du Val-de-Bénédiction, base Mérimée PA00103303',
                        'url' => 'https://www.pop.culture.gouv.fr/notice/merimee/PA00103303',
                    ],
                    [
                        'titre' => 'Fort Saint-André, base Mérimée PA00103306',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00103306',
                    ],
                    [
                        'titre' => 'Réaliser des travaux dans un site patrimonial remarquable, ministère de la Culture',
                        'url' => 'https://www.culture.gouv.fr/Thematiques/Monuments-Sites/Interventions-demarches/Realiser-des-travaux-dans-un-site-patrimonial-remarquable',
                    ],
                    [
                        'titre' => 'Villeneuve-lez-Avignon : le périmètre Site patrimonial remarquable pourrait être étendu aux Angles, Objectif Gard (2023)',
                        'url' => 'https://www.objectifsud.fr/patrimoine/villeneuve-lez-avignon-le-perimetre-site-patrimonial-remarquable-pourrait-etre-etendu-aux-angles-116107.php',
                    ],
                    [
                        'titre' => 'Carte des documents d\'urbanisme, Géoportail de l\'urbanisme',
                        'url' => 'https://www.geoportail-urbanisme.gouv.fr/map/',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Villeneuve-lès-Avignon',
                'html' => '<p>Le Rhône et son bras de Villeneuve bordent la commune, qui fait partie du territoire à risque important d\'inondation (TRI) d\'Avignon. Géorisques recense quinze arrêtés de catastrophe naturelle pour inondations et coulées de boue entre 1982 et 2021, et des arrêtés pour sécheresse, les derniers en 2019, 2022 et 2023.</p><p>La ville appartient à une région climatique marquée par des vents forts et un ensoleillement d\'environ 2 600 heures par an. Le <strong>mistral</strong>, canalisé et accéléré dans la vallée du Rhône, y souffle sec. Après les sécheresses, le retrait des sols argileux peut ouvrir des fissures en façade, souvent obliques autour des fenêtres et des portes. Ces désordres se traitent à leur cause avant de refaire un enduit.</p>',
                'sources' => [
                    [
                        'titre' => 'Villeneuve-lès-Avignon, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Villeneuve-l%C3%A8s-Avignon',
                    ],
                    [
                        'titre' => 'Risques de la commune (Villeneuve-lès-Avignon), Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/mes-risques/connaitre-les-risques-pres-de-chez-moi/rapport2?form-commune=true&codeInsee=30351',
                    ],
                    [
                        'titre' => 'Mistral (vent), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mistral_(vent)',
                    ],
                    [
                        'titre' => 'Dossier expert sur le retrait-gonflement des argiles, Géorisques',
                        'url' => 'https://www.georisques.gouv.fr/risques/retrait-gonflement-des-argiles',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
    'bourg-saint-andeol' => [
        'type' => 'commune',
        'nom' => 'Bourg-Saint-Andéol',
        'dep' => '07',
        'cp' => '07700',
        'lat' => 44.3742,
        'lng' => 4.6117,
        'meta_description' => 'Façadier à Bourg-Saint-Andéol : ravalement, enduits à la chaux, nettoyage de façade et joints de pierre pour les maisons du centre ancien. Devis gratuit.',
        'intro' => 'Nuances Façade réalise ravalement, enduits, nettoyage de façade et joints de pierre à Bourg-Saint-Andéol. La ville s\'étend sur la rive droite du Rhône, à hauteur de Pierrelatte, dans la petite vallée de la Tourne. Son centre ancien aligne des hôtels particuliers, dont plusieurs façades sur rue sont protégées au titre des monuments historiques.',
        'sections' => [
            [
                'titre' => 'Le bâti à Bourg-Saint-Andéol',
                'html' => '<p>Le centre historique compte une série d\'hôtels particuliers des XVIIe, XVIIIe et XIXe siècles. Il a beaucoup souffert pendant la guerre : le bombardement américain du 15 août 1944 a détruit un tiers de la vieille ville. De l\'hôtel Nicolaÿ, il ne reste qu\'une tour octogonale.</p><p>Le calcaire affleure jusque dans la ville. Dans le vallon de Tourne, deux résurgences typiques du relief karstique, le Grand et le Petit Goul, jaillissent à moins de 100 mètres l\'une de l\'autre ; entre elles, un bas-relief du dieu Mithra est gravé dans la falaise calcaire. Ce petit site est classé depuis 1934, et le bas-relief est lui-même classé monument historique.</p><p>Dans les protections du centre, la façade sur rue va souvent de pair avec l\'escalier et sa rampe en fer forgé. C\'est un bâti où chaque détail compte : avant un ravalement, on repère ce qui doit être conservé tel quel.</p>',
                'sources' => [
                    [
                        'titre' => 'Bourg-Saint-Andéol, Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Bourg-Saint-And%C3%A9ol',
                    ],
                    [
                        'titre' => 'Site classé des fontaines de Tourne, fiche de présentation (DREAL Auvergne-Rhône-Alpes)',
                        'url' => 'https://www.auvergne-rhone-alpes.developpement-durable.gouv.fr/IMG/pdf/fontaines_de_tourne-_fiche_de_presentation.pdf',
                    ],
                    [
                        'titre' => 'Liste des monuments historiques de l\'Ardèche, mise à jour octobre 2025 (DRAC Auvergne-Rhône-Alpes)',
                        'url' => 'https://www.culture.gouv.fr/Media/medias-creation-rapide/edifices-proteges-au-titre-des-monuments-historiques-ardeche-octobre-2025.pdf',
                    ],
                ],
            ],
            [
                'titre' => 'Faut-il une autorisation pour ravaler sa façade à Bourg-Saint-Andéol ?',
                'html' => '<p>La liste des monuments historiques de l\'Ardèche, mise à jour en octobre 2025, vise notamment plusieurs façades à Bourg-Saint-Andéol : les façades sur rue, cour et jardins de l\'hôtel Doyse (classées), les façades de l\'hôtel Balzagette du Charnève et de l\'hôtel Bonot de Villevrain, celles du presbytère, ainsi que la façade sur rue d\'un immeuble et d\'une maison du centre. L\'église romane Saint-Andéol est classée depuis 1914. L\'ancien palais des Évêques, des XVIe et XVIIe siècles, l\'est depuis 1946.</p><p>Ravaler un immeuble protégé, ou une maison située dans un secteur protégé comme les abords d\'un monument historique, demande une déclaration préalable. L\'unité départementale de l\'architecture et du patrimoine (UDAP) de l\'Ardèche propose une consultation avant le dépôt. Elle conseille d\'apporter un plan de situation, au moins deux photos de l\'existant et un descriptif des travaux avec matériaux, coloris et échantillons.</p><p>Le service urbanisme de la mairie vous dira si votre adresse est concernée.</p>',
                'sources' => [
                    [
                        'titre' => 'Liste des monuments historiques de l\'Ardèche, mise à jour octobre 2025 (DRAC Auvergne-Rhône-Alpes)',
                        'url' => 'https://www.culture.gouv.fr/Media/medias-creation-rapide/edifices-proteges-au-titre-des-monuments-historiques-ardeche-octobre-2025.pdf',
                    ],
                    [
                        'titre' => 'Ancien palais des Évêques, notice Mérimée PA00116676 (POP, ministère de la Culture)',
                        'url' => 'https://pop.culture.gouv.fr/notice/merimee/PA00116676',
                    ],
                    [
                        'titre' => 'Préparer votre rendez-vous avec l\'UDAP de l\'Ardèche, fiche conseil (ministère de la Culture)',
                        'url' => 'https://www.culture.gouv.fr/Media/medias-creation-rapide/Preparer-votre-rendez-vous-avec-l-UDAP-de-l-Ardeche-fiche-conseil_01-2023.pdf',
                    ],
                    [
                        'titre' => 'Ravaler ou repeindre une façade : règles d\'urbanisme (Service-Public)',
                        'url' => 'https://www.service-public.gouv.fr/particuliers/vosdroits/F36779',
                    ],
                ],
            ],
            [
                'titre' => 'Climat et exposition à Bourg-Saint-Andéol',
                'html' => '<p>La commune se trouve à la confluence de la Sardagne et du Rhône, qui borde son territoire à l\'est. Son plan de prévention des risques d\'inondation (PPRi), approuvé, étudie aussi le ruisseau des Abeilles, affluent de la Sardagne, et les ruisseaux de Pontpierre et du Lauzas.</p><p>Pour le Rhône, la crue de référence est celle du 31 mai 1856, recalculée dans les conditions actuelles d\'écoulement du fleuve, avec ses barrages et ses digues. Le zonage du PPRi, consultable sur Géorisques, indique si votre rue est en zone inondable : une information utile avant de reprendre un pied de façade.</p><p>Le mistral descend la vallée du Rhône depuis le nord. Ce vent sec peut dépasser 100 km/h en plaine ; mieux vaut éviter les jours de fort mistral pour poser un enduit ou un badigeon.</p>',
                'sources' => [
                    [
                        'titre' => 'PPRi de Bourg-Saint-Andéol, rapport de présentation (DDT de l\'Ardèche, novembre 2014)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/07DDT20100003/document/03467ddd-cd1f-4fb9-8b11-ec9365e95e6c',
                    ],
                    [
                        'titre' => 'PPRi Bourg-Saint-Andéol, fiche PPR (Géorisques)',
                        'url' => 'https://www.georisques.gouv.fr/donnee-risques/PPR/Fiche-ppr/pprn/07DDT20100003',
                    ],
                    [
                        'titre' => 'Mistral (vent), Wikipédia',
                        'url' => 'https://fr.wikipedia.org/wiki/Mistral_(vent)',
                    ],
                ],
            ],
        ],
        'maj' => '2026-12-14',
    ],
];
