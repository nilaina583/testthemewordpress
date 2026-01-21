<?php
get_header();
?>

<main id="primary" class="site-main">

    <!-- HERO BANNER -->
    <section class="hero-banner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="header-complex">
                        <span class="caption">Dominez le web grâce à :</span>
                        <h1 class="main-title mb-4">
                            Agence de <span class="text-gradient-v2">référencement SEO</span> haute performance
                        </h1>
                        <p class="lead mb-5">
                            Maximisez votre impact digital et surclassez vos concurrents avec une stratégie de visibilité scientifique, centrée sur le ROI.
                        </p>
                        <div class="listing mb-5">
                            <div class="hero-list-item d-flex align-items-center mb-3">
                                <i class="bi bi-shield-check text-primary me-3 fs-3"></i>
                                <div><strong>Audit Complet :</strong> Analyse sémantique et technique de précision.</div>
                            </div>
                            <div class="hero-list-item d-flex align-items-center mb-3">
                                <i class="bi bi-rocket-takeoff text-primary me-3 fs-3"></i>
                                <div><strong>Stratégie Agile :</strong> Déploiement rapide de contenus haute performance.</div>
                            </div>
                            <div class="hero-list-item d-flex align-items-center">
                                <i class="bi bi-graph-up-arrow text-primary me-3 fs-3"></i>
                                <div><strong>Résultats Mesurables :</strong> Suivi transparent de votre croissance organique.</div>
                            </div>
                        </div>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="#contact" class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-bold shadow-lg">Lancer mon Audit</a>
                            <a href="#services" class="btn btn-outline-dark btn-lg rounded-pill px-5 py-3 fw-bold">Découvrir nos solutions</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-visual-wrap text-end pe-lg-5">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/hero-clean.png" class="img-fluid floating-anim" alt="SEO Illustration Premium">
                    </div>
                </div>
            </div>
        </div>
        <div class="scroll-down d-none d-lg-block">
            <div class="mouse border-dark"></div>
        </div>
    </section>

    <!-- CLIENTS SECTION -->
    <section class="section-padding bg-light border-bottom">
        <div class="container text-center">
            <span class="caption-top">Une expertise validée par nos partenaires</span>
            <div class="row align-items-center justify-content-center mt-5">
                <div class="col-lg-10">
                    <div class="row align-items-center justify-content-center g-5">
                        <div class="col-4 col-md-2"><img src="https://via.placeholder.com/150x50?text=BRAND+1"
                                alt="Client 1" class="img-fluid client-logo"></div>
                        <div class="col-4 col-md-2"><img src="https://via.placeholder.com/150x50?text=BRAND+2"
                                alt="Client 2" class="img-fluid client-logo"></div>
                        <div class="col-4 col-md-2"><img src="https://via.placeholder.com/150x50?text=BRAND+3"
                                alt="Client 3" class="img-fluid client-logo"></div>
                        <div class="col-4 col-md-2"><img src="https://via.placeholder.com/150x50?text=BRAND+4"
                                alt="Client 4" class="img-fluid client-logo"></div>
                        <div class="col-4 col-md-2"><img src="https://via.placeholder.com/150x50?text=BRAND+5"
                                alt="Client 5" class="img-fluid client-logo"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES SECTION -->
    <section id="services" class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <span class="caption-top">Nos Solutions Digitales</span>
                <h2 class="display-5 fw-bold mb-4">Un écosystème de services complets pour accélérer vos revenus et
                    sécuriser votre avenir numérique</h2>
                <p class="text-muted col-lg-9 mx-auto lead px-3">
                    Dans un monde digital saturé, se démarquer nécessite bien plus qu'une simple présence. Nous avons
                    développé une méthodologie unique intégrant la technique, le contenu et l'UX pour garantir que
                    chaque pixel de votre site contribue directement à vos objectifs de vente et de notoriété.
                </p>
            </div>
            <div class="row g-4 mt-4">
                <!-- SEO -->
                <div class="col-md-4">
                    <div class="card card-service p-4 shadow-sm border-0 d-flex flex-column">
                        <div class="benefit-icon"><i class="bi bi-search"></i></div>
                        <h3 class="h4 fw-bold mb-3">Référencement Naturel (SEO) : Captez le trafic intentionniste</h3>
                        <p class="text-secondary mb-4 flex-grow-1">
                            Le référencement naturel n'est pas une option, c'est le fondement de votre rentabilité. Nos
                            experts SEO plongent dans les profondeurs des algorithmes pour optimiser chaque facette
                            technique et sémantique de votre plateforme. Du balisage HTML complexe à l'architecture de
                            liens internes, nous ne laissons rien au hasard pour vous assurer la première place sur les
                            requêtes les plus stratégiques et les plus rentables de votre secteur d'activité.
                        </p>
                        <a href="#"
                            class="btn btn-link text-primary fw-bold p-0 text-decoration-none border-0 align-self-start">En
                            savoir plus sur le SEO <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
                <!-- CONTENT -->
                <div class="col-md-4">
                    <div class="card card-service p-4 shadow-sm border-0 d-flex flex-column">
                        <div class="benefit-icon"><i class="bi bi-pen"></i></div>
                        <h3 class="h4 fw-bold mb-3">Rédaction Web & Copywriting : Convaincre et Convertir</h3>
                        <p class="text-secondary mb-4 flex-grow-1">
                            Un texte qui n'engage pas est un texte qui coûte de l'argent. Notre pôle éditorial combine
                            art du storytelling et exigences du SEO pour produire des contenus qui captivent
                            instantanément vos visiteurs. Nous rédigeons des pages de vente percutantes, des articles de
                            fond à haute valeur ajoutée et des fiches produits optimisées qui rassurent l'utilisateur,
                            assoient votre expertise et déclenchent l'acte d'achat avec une efficacité redoutable.
                        </p>
                        <a href="#"
                            class="btn btn-link text-primary fw-bold p-0 text-decoration-none border-0 align-self-start">Découvrir
                            notre pôle contenu <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
                <!-- WEB DEV -->
                <div class="col-md-4">
                    <div class="card card-service p-4 shadow-sm border-0 d-flex flex-column">
                        <div class="benefit-icon"><i class="bi bi-laptop"></i></div>
                        <h3 class="h4 fw-bold mb-3">Création de Sites Web : Votre vitrine technologique ultra-rapide
                        </h3>
                        <p class="text-secondary mb-4 flex-grow-1">
                            Votre site est souvent le premier point de contact avec vos futurs clients. Nous concevons
                            des plateformes web sur-mesure qui allient esthétique premium et performances techniques de
                            haut vol. En nous concentrant sur l'expérience utilisateur (UX) et l'interface (UI), nous
                            créons des environnements d'achat intuitifs et fluides, optimisés pour mobile, qui réduisent
                            drastiquement votre taux de rebond et maximisent chaque opportunité de conversion.
                        </p>
                        <a href="#"
                            class="btn btn-link text-primary fw-bold p-0 text-decoration-none border-0 align-self-start">Voir
                            nos réalisations web <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BENEFITS SECTION -->
    <section class="section-padding bg-dark text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="caption-top text-primary text-start">Prenez conscience de l'urgence</span>
                    <h2 class="display-5 fw-bold mb-4 text-gradient">L'inaction numérique est le risque le plus coûteux
                        pour votre entreprise aujourd'hui</h2>
                    <p class="lead mb-4 text-light opacity-75">
                        Pendant que vous hésitez, vos concurrents investissent et capturent chaque jour des parts de
                        marché qui vous étaient destinées. Le fossé numérique ne se contente pas de stagner ; il
                        s'élargit à une vitesse exponentielle, rendant le rattrapage de plus en plus onéreux et
                        difficile.
                    </p>
                    <div class="row g-4 mt-2">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start mb-4">
                                <div class="benefit-icon me-3 mt-1 bg-primary text-white flex-shrink-0"><i
                                        class="bi bi-graph-up-arrow"></i></div>
                                <div>
                                    <h4 class="h6 fw-bold text-white">Capture de ROI Immédiat</h4>
                                    <p class="small opacity-75">Nous transformons vos dépenses marketing en
                                        investissements rentables grâce à un suivi précis des conversions et une
                                        optimisation constante des flux de revenus.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start mb-4">
                                <div class="benefit-icon me-3 mt-1 bg-primary text-white flex-shrink-0"><i
                                        class="bi bi-shield-lock-fill"></i></div>
                                <div>
                                    <h4 class="h6 fw-bold text-white">Pérennité de l'Autorité</h4>
                                    <p class="small opacity-75">Notre méthodologie protège votre marque contre les mises
                                        à jour algorithmiques brutales et assure une dominance stable sur le long terme.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 ps-lg-5">
                    <div class="p-5 bg-white text-dark rounded-4 shadow-lg border-start border-primary border-5">
                        <h3 class="h3 fw-bold mb-4">Le diagnostic est sans appel : Le danger du statu quo numérique</h3>
                        <p class="mb-4 text-secondary">
                            Les chiffres ne mentent pas. Un site qui perd de sa visibilité sur Google est un site qui
                            meurt à petit feu. Ignorer l'évolution des comportements de recherche et les nouvelles
                            exigences techniques, c'est accepter de devenir invisible pour 90% de votre clientèle
                            potentielle.
                        </p>
                        <div class="risk-list">
                            <div class="d-flex align-items-center mb-3">
                                <div class="badge bg-danger rounded-circle p-2 me-3"><i class="bi bi-x-lg"></i></div>
                                <span class="fw-bold">Perte irrémédiable de confiance et d'autorité de marque</span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div class="badge bg-danger rounded-circle p-2 me-3"><i class="bi bi-x-lg"></i></div>
                                <span class="fw-bold">Augmentation vertigineuse des coûts d'acquisition client
                                    (Ads)</span>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div class="badge bg-danger rounded-circle p-2 me-3"><i class="bi bi-x-lg"></i></div>
                                <span class="fw-bold">Obsolescence technique et vulnérabilité face aux concurrents
                                    agiles</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <div class="badge bg-danger rounded-circle p-2 me-3"><i class="bi bi-x-lg"></i></div>
                                <span class="fw-bold">Décroissance progressive du chiffre d'affaires organique</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROCESS SECTION -->
    <section class="section-padding overflow-hidden">
        <div class="container">
            <div class="text-center mb-5">
                <span class="caption-top">Notre Méthode de Travail</span>
                <h2 class="display-5 fw-bold mb-4">Un parcours structuré et transparent vers l'excellence digitale</h2>
                <p class="text-muted col-lg-8 mx-auto">Nous ne croyons pas aux solutions miracles. Notre succès repose
                    sur un processus rigoureux, itératif et entièrement personnalisé selon les spécificités de votre
                    marché.</p>
            </div>
            <div class="row g-4 mt-5 position-relative">
                <!-- STEP 1 -->
                <div class="col-md-3">
                    <div class="text-center px-3">
                        <div class="display-1 fw-bold text-light opacity-50 mb-n3">01</div>
                        <h4 class="fw-bold position-relative">Immersion & Audit</h4>
                        <p class="text-secondary small mt-3">
                            Nous analysons en profondeur votre historique, votre stack technique et le paysage
                            concurrentiel pour identifier chaque faille et chaque levier de croissance inexploité. C'est
                            l'étape cruciale du diagnostic.
                        </p>
                    </div>
                </div>
                <!-- STEP 2 -->
                <div class="col-md-3">
                    <div class="text-center px-3">
                        <div class="display-1 fw-bold text-light opacity-50 mb-n3">02</div>
                        <h4 class="fw-bold position-relative">Stratégie & Roadmap</h4>
                        <p class="text-secondary small mt-3">
                            Nous élaborons un plan d'action détaillé avec des indicateurs de performance (KPIs) clairs.
                            Vous savez exactement où nous allons, comment nous y allons, et quels résultats attendre à
                            chaque étape.
                        </p>
                    </div>
                </div>
                <!-- STEP 3 -->
                <div class="col-md-3">
                    <div class="text-center px-3">
                        <div class="display-1 fw-bold text-light opacity-50 mb-n3">03</div>
                        <h4 class="fw-bold position-relative">Déploiement Agile</h4>
                        <p class="text-secondary small mt-3">
                            Nos experts techniques et éditoriaux entrent en piste. Optimisations structurelles,
                            rédaction de contenus haute performance et netlinking qualitatif sont mis en œuvre avec une
                            précision d'orfèvre.
                        </p>
                    </div>
                </div>
                <!-- STEP 4 -->
                <div class="col-md-3">
                    <div class="text-center px-3">
                        <div class="display-1 fw-bold text-light opacity-50 mb-n3">04</div>
                        <h4 class="fw-bold position-relative">Analyse & Itération</h4>
                        <p class="text-secondary small mt-3">
                            Le travail ne s'arrête jamais. Nous monitorons les résultats en temps réel, ajustons la
                            stratégie selon les retours data et restons en veille constante pour maintenir votre
                            position de leader.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS SECTION -->
    <section class="section-padding bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="caption-top">Retours d'Expérience</span>
                <h2 class="display-5 fw-bold mb-4">Ce que nos partenaires disent de notre collaboration et de leurs
                    résultats</h2>
            </div>
            <div class="row g-4 mt-4">
                <!-- TESTIMONIAL 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white p-5 rounded-4 shadow-sm h-100 border-top border-primary border-4">
                        <div class="text-warning mb-4"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i></div>
                        <p class="fst-italic text-secondary mb-4 lead">
                            "En faisant appel à cette agence, nous espérions une légère amélioration. Le résultat a
                            dépassé toutes nos attentes : une augmentation de notre trafic organique de +250% et un
                            doublement de nos demandes de devis via le site. Une transparence et un professionnalisme
                            exemplaires."
                        </p>
                        <div class="d-flex align-items-center mt-auto">
                            <div class="flex-shrink-0 bg-primary rounded-circle text-white d-flex align-items-center justify-content-center fw-bold"
                                style="width: 50px; height: 50px;">JD</div>
                            <div class="ms-3">
                                <h5 class="mb-0 fw-bold">Julien Durand</h5>
                                <small class="text-muted">Directeur Marketing, E-Logistics</small>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- TESTIMONIAL 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white p-5 rounded-4 shadow-sm h-100 border-top border-primary border-4">
                        <div class="text-warning mb-4"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i></div>
                        <p class="fst-italic text-secondary mb-4 lead">
                            "Leur expertise en rédaction web a littéralement transformé notre blog en un outil de vente
                            puissant. Nos articles ne se contentent plus d'être lus, ils convertissent. C'est
                            l'investissement le plus rentable que nous ayons fait pour notre notoriété cette année."
                        </p>
                        <div class="d-flex align-items-center mt-auto">
                            <div class="flex-shrink-0 bg-primary rounded-circle text-white d-flex align-items-center justify-content-center fw-bold"
                                style="width: 50px; height: 50px;">SM</div>
                            <div class="ms-3">
                                <h5 class="mb-0 fw-bold">Sophie Martin</h5>
                                <small class="text-muted">Fondatrice, GreenLife Bio</small>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- TESTIMONIAL 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="bg-white p-5 rounded-4 shadow-sm h-100 border-top border-primary border-4">
                        <div class="text-warning mb-4"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i
                                class="bi bi-star-fill"></i></div>
                        <p class="fst-italic text-secondary mb-4 lead">
                            "Un virage à 180 degrés pour notre site e-commerce. La refonte technique et le travail sur
                            la structure SEO nous ont permis de repasser devant nos plus gros concurrents sur des
                            mots-clés ultra-compétitifs. Une équipe passionnée et redoutablement efficace."
                        </p>
                        <div class="d-flex align-items-center mt-auto">
                            <div class="flex-shrink-0 bg-primary rounded-circle text-white d-flex align-items-center justify-content-center fw-bold"
                                style="width: 50px; height: 50px;">RB</div>
                            <div class="ms-3">
                                <h5 class="mb-0 fw-bold">Robert Bernard</h5>
                                <small class="text-muted">Responsable Digital, LuxInteriors</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section class="section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="text-center mb-5">
                        <span class="caption-top">Des réponses claires pour vos projets</span>
                        <h2 class="display-5 fw-bold mb-4">Questions fréquentes : Mieux comprendre l'impact du SEO et de
                            nos méthodes</h2>
                        <p class="text-muted lead">Nous croyons à la transparence totale. Voici les réponses aux
                            interrogations les plus courantes de nos futurs partenaires.</p>
                    </div>
                    <div class="accordion accordion-flush mt-5" id="faqAccordion">
                        <!-- FAQ 1 -->
                        <div class="accordion-item faq-item border-bottom mb-3 pb-3">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button collapsed shadow-none border-0 fs-5" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false"
                                    aria-controls="collapseOne">
                                    Quel est le délai réaliste pour obtenir un retour sur investissement (ROI) positif
                                    en SEO ?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary lh-lg">
                                    Le référencement naturel est un investissement de moyen à long terme. S'il est
                                    possible de voir des améliorations techniques en quelques semaines, les sauts
                                    majeurs de positionnement et de trafic surviennent généralement entre le 4ème et le
                                    8ème mois. Cette durée s'explique par le temps nécessaire à Google pour indexer les
                                    changements, évaluer la qualité du nouveau contenu et valider l'autorité croissante
                                    de votre profil de liens. C'est l'assurance d'une croissance stable et durable,
                                    contrairement à la publicité payante qui s'arrête dès que vous coupez le budget.
                                </div>
                            </div>
                        </div>
                        <!-- FAQ 2 -->
                        <div class="accordion-item faq-item border-bottom mb-3 pb-3">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed shadow-none border-0 fs-5" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false"
                                    aria-controls="collapseTwo">
                                    Comment garantissez-vous que mon site ne sera pas pénalisé par les futures mises à
                                    jour de Google ?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary lh-lg">
                                    Nous pratiquons exclusivement ce qu'on appelle le "White Hat SEO". Cela signifie que
                                    nous respectons scrupuleusement les consignes de qualité établies par les moteurs de
                                    recherche. Au lieu de chercher des failles temporaires à exploiter, nous nous
                                    concentrons sur les piliers fondamentaux : un site techniquement parfait, une
                                    expérience utilisateur irréprochable et un contenu qui apporte une réelle valeur
                                    ajoutée. En alignant vos intérêts sur ceux des utilisateurs de Google, nous
                                    transformons chaque mise à jour algorithmique en une opportunité de monter encore
                                    plus haut dans les résultats.
                                </div>
                            </div>
                        </div>
                        <!-- FAQ 3 -->
                        <div class="accordion-item faq-item border-bottom mb-3 pb-3">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed shadow-none border-0 fs-5" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false"
                                    aria-controls="collapseThree">
                                    Pourquoi choisir votre agence plutôt qu'un freelance ou une solution automatisée ?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                                data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary lh-lg">
                                    La différence réside dans la profondeur de l'expertise et la complémentarité des
                                    compétences. En travaillant avec notre agence, vous bénéficiez de l'œil aguerri de
                                    consultants SEO, de développeurs experts en performance web et de copywriters
                                    spécialisés dans la conversion. Là où un freelance peut manquer de temps ou de
                                    ressources techniques, nous offrons une structure solide, des outils d'analyse
                                    premium inaccessibles au grand public, et une vision stratégique globale à 360° que
                                    les outils d'IA ne peuvent pas encore égaler en termes de stratégie métier et
                                    d'opportunités de marché.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
    </section>

    <!-- BLOG SECTION -->
    <section class="section-padding bg-light border-top">
        <div class="container">
            <div class="row align-items-end mb-5">
                <div class="col-md-8">
                    <span class="caption-top">Notre Journal du Digital</span>
                    <h2 class="display-5 fw-bold mb-0">Décryptage stratégique : Maîtrisez les codes du marketing moderne
                        et du SEO technique</h2>
                </div>
                <div class="col-md-4 text-md-end mt-4 mt-md-0">
                    <a href="#" class="btn btn-outline-primary rounded-pill px-4 fw-bold">Consulter toutes nos
                        analyses</a>
                </div>
            </div>
            <div class="row g-4 mt-4">
                <?php
                $args = array('posts_per_page' => 3);
                $blog_query = new WP_Query($args);
                if ($blog_query->have_posts()):
                    while ($blog_query->have_posts()):
                        $blog_query->the_post();
                        ?>
                        <div class="col-md-4">
                            <article class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden card-service">
                                <div class="card-body p-4 d-flex flex-column">
                                    <span
                                        class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill mb-3 align-self-start px-3 py-2 fw-bold small">Actualité
                                        SEO</span>
                                    <h3 class="h5 fw-bold mb-3 lh-base"><?php the_title(); ?></h3>
                                    <p class="text-secondary mb-4 flex-grow-1">
                                        <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
                                    </p>
                                    <a href="<?php the_permalink(); ?>"
                                        class="text-primary fw-bold text-decoration-none mt-auto">Lire l'analyse complète <i
                                            class="bi bi-chevron-right small"></i></a>
                                </div>
                            </article>
                        </div>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                else:
                    ?>
                    <!-- Fallback placeholders if no blog posts -->
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-service">
                            <h3 class="h5 fw-bold mb-3">L'impact des Core Web Vitals sur votre positionnement en 2024</h3>
                            <p class="text-secondary flex-grow-1">Analyse détaillée de l'influence de la vitesse de
                                chargement et de la stabilité visuelle sur votre indice de confiance Google...</p>
                            <a href="#" class="text-primary fw-bold text-decoration-none mt-auto">Lire la suite <i
                                    class="bi bi-chevron-right small"></i></a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-service">
                            <h3 class="h5 fw-bold mb-3">Netlinking : Comment identifier et obtenir des liens de haute
                                autorité</h3>
                            <p class="text-secondary flex-grow-1">Découvrez notre méthodologie secrète pour bâtir un profil
                                de liens robuste et naturel qui résiste au temps...</p>
                            <a href="#" class="text-primary fw-bold text-decoration-none mt-auto">Lire la suite <i
                                    class="bi bi-chevron-right small"></i></a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-4 card-service">
                            <h3 class="h5 fw-bold mb-3">Psychologie du Copywriting : 5 leviers pour doubler vos conversions
                            </h3>
                            <p class="text-secondary flex-grow-1">Comprendre comment vos lecteurs pensent pour rédiger des
                                contenus qui déclenchent irrésistiblement l'action...</p>
                            <a href="#" class="text-primary fw-bold text-decoration-none mt-auto">Lire la suite <i
                                    class="bi bi-chevron-right small"></i></a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION (FORM CTA) -->
    <section id="contact" class="section-padding bg-primary text-white position-relative">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <span class="caption-top text-white opacity-75">Une opportunité unique de croissance</span>
                    <h2 class="display-4 fw-bold mb-4">Ne laissez plus votre site dans l'ombre : Réservez votre audit
                        stratégique offert dès aujourd'hui</h2>
                    <p class="lead mb-5 opacity-85">
                        Chaque site a un potentiel inexploité. Nos consultants seniors analysent personnellement votre
                        domaine pour vous fournir une feuille de route concrète, sans artifice commercial. Profitez de
                        30 minutes de conseil gratuit pour poser les bases de votre future dominance digitale.
                    </p>
                    <div class="listing mb-5">
                        <ul class="list-unstyled">
                            <li class="mb-4 d-flex align-items-center">
                                <div class="badge bg-white text-primary rounded-circle p-2 me-3"><i
                                        class="bi bi-telephone-fill"></i></div> <strong>Assistance Prioritaire
                                    :</strong> +33 1 23 45 67 89
                            </li>
                            <li class="mb-4 d-flex align-items-center">
                                <div class="badge bg-white text-primary rounded-circle p-2 me-3"><i
                                        class="bi bi-envelope-fill"></i></div> <strong>Expertise par Email :</strong>
                                strategie@testtheme.com
                            </li>
                            <li class="d-flex align-items-center">
                                <div class="badge bg-white text-primary rounded-circle p-2 me-3"><i
                                        class="bi bi-geo-alt-fill"></i></div> <strong>Siège Social :</strong> 123 Avenue
                                de l'Innovation, 75008 Paris
                            </li>
                        </ul>
                    </div>
                    <div class="alert bg-white bg-opacity-10 border-0 p-4 rounded-4 mb-0">
                        <p class="mb-0 fs-5"><i class="bi bi-info-circle-fill me-2"></i> <strong>Note :</strong> Nous ne
                            prenons que 3 nouveaux partenaires par mois pour garantir une attention totale et des
                            résultats d'exception. Ne tardez pas.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-form-glass text-dark shadow-lg">
                        <h4 class="fw-bold mb-4">Demander mon étude de potentiel</h4>
                        <form action="#" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small">Votre Nom Complet *</label>
                                    <input type="text" class="form-control rounded-3 border-0 bg-white p-3 shadow-none"
                                        placeholder="Ex: Marc Lavoine" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold small">Email Professionnel *</label>
                                    <input type="email" class="form-control rounded-3 border-0 bg-white p-3 shadow-none"
                                        placeholder="nom@entreprise.com" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Adresse du site web à auditer (si
                                    existant)</label>
                                <input type="url" class="form-control rounded-3 border-0 bg-white p-3 shadow-none"
                                    placeholder="https://www.votre-site.com">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Secteur d'activité & Concurrence</label>
                                <input type="text" class="form-control rounded-3 border-0 bg-white p-3 shadow-none"
                                    placeholder="Ex: E-commerce, Services B2B...">
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold small">Décrivez vos objectifs principaux et vos freins
                                    actuels *</label>
                                <textarea class="form-control rounded-3 border-0 bg-white p-3 shadow-none" rows="4"
                                    placeholder="Besoin de plus de trafic, baisse de positions, refonte de site..."
                                    required></textarea>
                            </div>
                            <button type="submit"
                                class="btn btn-dark w-100 py-3 rounded-pill fw-bold shadow-sm transition-all">Lancer mon
                                Audit Gratuit <i class="bi bi-rocket-takeoff-fill ms-2"></i></button>
                            <p class="text-muted small text-center mt-3 mb-0"><i class="bi bi-lock-fill me-1"></i> Vos
                                données sont sécurisées et ne seront jamais partagées.</p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
