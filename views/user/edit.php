<div class="flex flex-col items-center justify-center px-6 py-8 my-16 mx-auto md:h-[calc(100vh-136px)] lg:py-0">
    <div class="bg-white w-1/2 shadow-lg rounded-lg px-6 py-4">
        <div class="p-6 space-y-4 md:space-y-6 sm:p-8">

            <?php if (isset($error)) { ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Oups ! </strong>
                    <span class="block sm:inline"><?= $error ?></span>
                </div>
            <?php } ?>

            <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl"><i class="fas fa-pen"></i> Modifier mon Profil</h1>
            <form class="space-y-4 md:space-y-4" action="/edit" method="post">
                <div>
                    <label for="nom" class="block text-gray-800 font-semibold mb-2">Nom</label>
                    <input type="text" name="nom" id="nom" placeholder="<?= $user->nomemprunteur ?>" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                </div>
                <div>
                    <label for="prenom" class="block text-gray-800 font-semibold mb-2">Prénom</label>
                    <input type="text" name="prenom" id="prenom" placeholder="<?= $user->prenomemprunteur ?>" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                </div>
                <div>
                    <label for="email" class="block text-gray-800 font-semibold mb-2">Email</label>
                    <input type="email" name="email" id="email" placeholder="<?= $user->emailemprunteur ?>" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                </div>
                <div>
                    <label for="tel" class="block text-gray-800 font-semibold mb-2">Téléphone</label>
                    <input type="text" name="tel" id="tel" maxlength="10" placeholder="<?= $user->telportable ?>" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                </div>
                <div class="border-t border-t-black pt-2">
                    <p class="italic text-sm">Pour modifiez votre mot de passe, veuillez entrer votre mot de passe actuel et votre nouveau.</p>
                </div>
                <div>
                    <label for="password" class="block text-gray-800 font-semibold mb-2">Mot de Passe Actuel</label>
                    <input type="password" name="password" id="password" placeholder="Mot de Passe Actuel" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                </div>
                <div>
                    <label for="password2" class="block text-gray-800 font-semibold mb-2">Nouveau Mot de Passe </label>
                    <input type="password" name="password2" id="password2" placeholder="Nouveau Mot de Passe" class="bg-gray-50 border border-gray-300 text-gray-900 sm:text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5">
                </div>
                <div class="text-center">
                    <button type="submit" class="bg-indigo-600 text-white hover:bg-indigo-900 font-bold py-3 px-6 rounded-full">Sauvegarder les Modifications</button>
                </div>
            </form>
        </div>
    </div>
</div>