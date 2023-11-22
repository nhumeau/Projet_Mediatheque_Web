<div class="container mx-auto py-8 min-h-[calc(100vh-136px)]">
    <div class="flex flex-wrap">
        <!-- Colonne de gauche -->
        <div class="w-full md:w-1/2 px-4">
            <img src="/public/assets/<?= $ressource->image ?>"
                 alt="Image du livre"
                 class="mb-4 rounded-lg object-cover m-auto h-[70vh]">
        </div>

        <!-- Colonne de droite -->
        <div class="w-full md:w-1/2 px-4 mt-6 md:mt-0">
            <div class="bg-white shadow-lg rounded-lg px-6 py-4">
                <h1 class="text-3xl font-bold text-gray-900 mb-4"><?= $ressource->titre ?></h1>
                <p class="text-gray-600 mb-2">Année de publication: <span
                            class="font-semibold"><?= $ressource->anneesortie ?></span></p>
                <p class="text-gray-600 mb-2">Auteur(s) : <span class="font-semibold"><?= $ressource->auteur ?></span></p>
                <p class="text-gray-600 mb-2">Langue : <span class="font-semibold"><?= $ressource->langue ?></span></p>
                <p class="text-gray-600 mb-2">ISBN : <span class="font-semibold"><?= $ressource->isbn ?></span></p>
                <p class="text-gray-600 mb-2">Description: <span class="font-semibold">
                        <?= $ressource->description ?>
                </p>

                <!-- Bouton pour emprunter un exemplaire -->
                <?php 
                if (isset($_SESSION['LOGIN'])) {
                    if ($exemplaire) { ?>

                        <form id="exemplaire" method="post" class="text-center pt-5 pb-3" action="/catalogue/emprunter">
                            <input type="hidden" name="idRessource" value="<?= $ressource->idressource ?>">
                            <input type="hidden" name="idExemplaire" value="<?= $exemplaire->idexemplaire ?>">
                            <button type="submit" <?php echo ($_SESSION['LOGIN']->nbemprunts >= 3) ? 'disabled' : ''; ?>
                            <?php echo ($_SESSION['LOGIN']->nbemprunts >= 3) ? 'class="bg-gray-600 text-white hover:cursor-not-allowed hover:bg-gray-800 font-bold py-3 px-6 rounded-full"' : 'class="bg-indigo-600 text-white hover:bg-indigo-900 font-bold py-3 px-6 rounded-full"'; ?>>
                                <?php echo ($_SESSION['LOGIN']->nbemprunts >= 3) ? "Vous avez trop d'emprunts en cours" : 'Emprunter'; ?>
                            </button>
                        </form>
    
                    <?php }} ?>
            </div>
        </div>
        <div class="w-full px-4 mt-6 md:mt-0">
            <div class="bg-white shadow-lg rounded-lg px-6 py-4">
                <h1 class="text-3xl font-bold text-gray-900 mb-4"><i class="fas fa-comment-dots"></i>  Commentaires Emprunteur</h1>
                <?php if ($publier == true) { ?>
                    <form id="posterCommentaire" action="/catalogue/commentaire" method="post" class="w-full py-2 px-4 border-b border-slate-700">
                        <input type="hidden" name="idRessource" value="<?= $ressource->idressource ?>">
                        <input type="hidden" name="idEmprunteur" value="<?= $_SESSION['LOGIN']->idemprunteur ?>">
                        <textarea id="comment" name="comment" maxlength="1000" rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" placeholder="Laissez votre avis..."></textarea>
                        <button type="submit" class="bg-indigo-600 text-white hover:bg-indigo-900 font-bold mt-4 py-3 px-6 rounded-full">Poster</button>
                    </form>
                <?php }
                    if (count($commentaires) > 0) {
                    foreach ($commentaires as $commentaire) { ?>
                    <div class="w-full py-2 px-4 bg-gray-50 mt-2 rounded-lg border border-gray-300">
                        <p class="text-gray-400 mb-2">Publié le <span class="italic"><?= $commentaire->datecom ?></span> par <span class="italic"><?= $commentaire->prenomemprunteur ?> <?= $commentaire->nomemprunteur ?></span></p>
                        <p class="text-gray-600 mb-2"><?= $commentaire->descriptioncom ?></p>
                    </div>
                <?php }}
                    else {
                        echo "<div class='w-full py-2 px-4 bg-gray-50 mt-4 rounded-lg border border-gray-300'><p class='text-gray-600 italic mb-2'>Aucun commentaire</p></div>";
                    }
                ?>
            </div>
        </div>
    </div>
</div>

<script>

    document.querySelector("#exemplaire").addEventListener("submit", async (e) => {
        e.preventDefault()
        const result = await Swal.fire({
            title: 'Confirmer l\'emprunt ?',
            text: "Souhaitez-vous emprunter cette ressource ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Oui',
            cancelButtonText: 'Non'
        })
        if (result.isConfirmed) {
            e.target.submit()
        }
    });

</script>