<div class="container mx-auto py-8 min-h-[calc(100vh-136px)]">
    <h2 class="text-3xl font-bold text-gray-800 mb-4"><?= $titre ?></h2>
    <div class="container mx-auto py-8">
        <h3 class="mb-4 font-semibold text-2xl text-gray-800">Catégories</h3>
        <ul class="flex flex-wrap gap-4 sm:flex-row">
        <?php foreach ($categories as $categorie) {
            if ($categorie->idcategorie == $type) {
                $class = "style-categorie-select";
            } else {
                $class = "style-categorie";
            }

            echo "<li class='" . $class . "'><a href='/catalogue/" . $categorie->idcategorie . "'>" . $categorie->libellecategorie . "</a></li>";
        } ?>
            <li class="clear-filter"><a href="/catalogue/all">Effacez le Filtre</a></li>
        </ul>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8 container mx-auto">
        <?php foreach ($catalogue as $ressource) { ?>

            <a href="/catalogue/detail/<?= $ressource->idressource ?>" class="bg-white rounded-lg shadow-lg">
                <img loading="lazy" src="/public/assets/<?= $ressource->image ?>" alt="<?= htmlspecialchars($ressource->titre) ?>" class="w-full h-64 object-cover object-center rounded-t-lg">
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-800 mb-2 truncate"><?= $ressource->titre ?></h3>
                    <div class="w-fit flex justify-center items-center font-medium py-1 px-2 bg-white rounded-full text-blue-700 bg-blue-100 border border-blue-300 ">
                        <div class="text-xs font-normal leading-none max-w-full flex-initial">
                            <?= $ressource->libellecategorie ?>
                        </div>
                    </div>
                </div>
            </a>

        <?php } ?>
    </div>
</div>