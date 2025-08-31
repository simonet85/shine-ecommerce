<x-layouts.app>
    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-arvea">
        <div class="container-arvea">
            <div class="text-center">
                <h1 class="section-title">Politique de Confidentialité</h1>
                <p class="section-subtitle">
                    Comment nous protégeons et utilisons vos données personnelles
                </p>
            </div>
        </div>
    </section>

    <!-- Content Section -->
    <section class="py-20 bg-white">
        <div class="container-arvea">
            <div class="max-w-4xl mx-auto prose prose-lg">
                <div class="mb-8">
                    <h2 class="text-2xl font-serif font-bold text-[#7a6b5f] mb-4">
                        Dernière mise à jour : {{ date('d/m/Y') }}
                    </h2>
                    <p class="text-gray-600">
                        Arvéa Nature s'engage à protéger votre vie privée. Cette politique de confidentialité 
                        explique comment nous collectons, utilisons et protégeons vos informations personnelles.
                    </p>
                </div>

                <div class="space-y-8">
                    <!-- Information Collection -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            1. Informations que nous collectons
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-2">Informations personnelles</h4>
                                <ul class="text-gray-600 space-y-1">
                                    <li>• Nom et prénom</li>
                                    <li>• Adresse email</li>
                                    <li>• Adresse postale</li>
                                    <li>• Numéro de téléphone</li>
                                    <li>• Informations de paiement</li>
                                </ul>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-800 mb-2">Informations techniques</h4>
                                <ul class="text-gray-600 space-y-1">
                                    <li>• Adresse IP</li>
                                    <li>• Type de navigateur</li>
                                    <li>• Pages visitées</li>
                                    <li>• Temps passé sur le site</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Use of Information -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            2. Utilisation de vos informations
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Nous utilisons vos informations pour :
                        </p>
                        <ul class="text-gray-600 space-y-2">
                            <li>• Traiter et expédier vos commandes</li>
                            <li>• Communiquer avec vous concernant votre compte</li>
                            <li>• Envoyer des newsletters et offres promotionnelles (avec votre consentement)</li>
                            <li>• Améliorer nos services et l'expérience utilisateur</li>
                            <li>• Respecter nos obligations légales</li>
                        </ul>
                    </div>

                    <!-- Data Sharing -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            3. Partage de vos informations
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Nous ne vendons jamais vos informations personnelles. Nous pouvons partager vos données avec :
                        </p>
                        <ul class="text-gray-600 space-y-2">
                            <li>• Nos prestataires de services (livraison, paiement)</li>
                            <li>• Les autorités compétentes si requis par la loi</li>
                            <li>• Nos partenaires de confiance (avec votre consentement explicite)</li>
                        </ul>
                    </div>

                    <!-- Data Security -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            4. Sécurité de vos données
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Nous mettons en place des mesures de sécurité appropriées pour protéger vos informations :
                        </p>
                        <ul class="text-gray-600 space-y-2">
                            <li>• Chiffrement SSL pour toutes les transmissions</li>
                            <li>• Accès restreint aux données personnelles</li>
                            <li>• Surveillance continue de nos systèmes</li>
                            <li>• Sauvegardes sécurisées</li>
                        </ul>
                    </div>

                    <!-- Your Rights -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            5. Vos droits
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Conformément au RGPD, vous avez le droit de :
                        </p>
                        <ul class="text-gray-600 space-y-2">
                            <li>• Accéder à vos données personnelles</li>
                            <li>• Rectifier vos informations</li>
                            <li>• Supprimer vos données</li>
                            <li>• Limiter le traitement</li>
                            <li>• Vous opposer au traitement</li>
                            <li>• Portabilité des données</li>
                        </ul>
                    </div>

                    <!-- Cookies -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            6. Cookies
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Nous utilisons des cookies pour améliorer votre expérience :
                        </p>
                        <ul class="text-gray-600 space-y-2">
                            <li>• Cookies de session pour maintenir votre connexion</li>
                            <li>• Cookies analytiques pour comprendre l'utilisation du site</li>
                            <li>• Cookies de préférences pour mémoriser vos choix</li>
                        </ul>
                        <p class="text-gray-600 mt-4">
                            Vous pouvez désactiver les cookies dans les paramètres de votre navigateur.
                        </p>
                    </div>

                    <!-- Contact -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            7. Nous contacter
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Pour toute question concernant cette politique de confidentialité :
                        </p>
                        <div class="space-y-2 text-gray-600">
                            <p>Email : <a href="mailto:privacy@arvea-nature.com" class="text-[#7a6b5f] hover:underline">privacy@arvea-nature.com</a></p>
                            <p>Téléphone : <a href="tel:+33123456789" class="text-[#7a6b5f] hover:underline">+33 1 23 45 67 89</a></p>
                            <p>Adresse : 123 Beauty Lane, Cosmetics City, CO 12345, France</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
