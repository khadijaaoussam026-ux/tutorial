<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Khadija | Junior Web Developer</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- En-tête -->
    <header class="entete">
        <div class="conteneur">
            <a href="#accueil" class="logo">Portfolio</a>

            <nav class="menu">
                <a href="#accueil">Accueil</a>

                <a href="#projets">Projets</a>
                <a href="#contact">Contact</a>
            </nav>
        </div>
    </header>

    <main>

        <!-- Accueil -->
        <section class="accueil" id="accueil">
            <div class="conteneur">
                <h1>Hi, I'm Khadija</h1>

                <h2>Junior Web Developer</h2>

               
                <a href="#projets" class="bouton">See projets</a>
               
            </div>
        </section>

     

        <!-- Compétences -->
        <section class="competences" id="competences">
            <div class="conteneur">
                <h2>Skills</h2>

                <div class="competences-grille">

                    <div class="carte-competence">
                        <h3>HTML</h3>
                        <p>Structure des pages web</p>
                    </div>

                    <div class="carte-competence">
                        <h3>CSS</h3>
                        <p>Design et mise en page</p>
                    </div>

                    <div class="carte-competence">
                        <h3>PHP</h3>
                        <p>Développement dynamique</p>
                    </div>

                   

                </div>
            </div>
        </section>

        <!-- Projets -->
        <section class="projets" id="projets">
            <div class="conteneur">

                <h4>Projects</h4>

                <?php if (empty($projects)): ?>

                    <p>No project available the moment</p>

                <?php else: ?>

                    <div class="projets-grille">

                        <?php foreach ($projects as $project): ?>

                            <article class="carte-projet">

                                <h3>
                                    <?= htmlspecialchars($project['titre']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($project['description']) ?>
                                </p>

                                <p>
                                    Date :
                                    <?= htmlspecialchars($project['date']) ?>
                                </p>

                               

                                <?php if ($project['featured']): ?>
                                    <span>Featured project</span>
                                <?php endif; ?>

                            </article>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </div>
        </section>

        <!-- Contact -->
        <section class="contact" id="contact">
            <div class="conteneur">

                <h2> Contact</h2>

                <p>
                    Thank you for visiting my portfolio
                </p>

            </div>
        </section>

    </main>

    <!-- Pied de page -->
    <footer class="pied">
        <div class="conteneur">
            <p>
                &copy; <?= date('Y') ?> Khadija.
                Portfolio réalisé avec HTML, CSS et PHP.
            </p>
        </div>
    </footer>

</body>
</html>
