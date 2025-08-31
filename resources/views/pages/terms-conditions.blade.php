<x-layouts.app>
    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-arvea">
        <div class="container-arvea">
            <div class="text-center">
                <h1 class="section-title">Conditions Générales</h1>
                <p class="section-subtitle">
                    Les conditions d'utilisation de notre site et de nos services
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
                        En utilisant le site web d'Arvéa Nature, vous acceptez les présentes conditions générales. 
                        Veuillez les lire attentivement avant de passer commande.
                    </p>
                </div>

                <div class="space-y-8">
                    <!-- General Information -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            1. Informations générales
                        </h3>
                        <div class="space-y-4 text-gray-600">
                                                         <p>
                                 <strong>Éditeur du site :</strong> Arvéa Nature<br>
                                 <strong>Adresse :</strong> 123 Avenue des F.A.N, Cocody, Abidjan, Côte d'Ivoire<br>
                                 <strong>Email :</strong> contact@arvea-nature.com<br>
                                 <strong>Téléphone :</strong> +225 27 22 49 56 78<br>
                                 <strong>RCCM :</strong> CI-ABJ-2024-B-12345
                             </p>
                            <p>
                                <strong>Hébergeur :</strong> Laragon<br>
                                <strong>Directeur de publication :</strong> Emma Laurent
                            </p>
                        </div>
                    </div>

                    <!-- Products -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            2. Produits et services
                        </h3>
                        <div class="space-y-4">
                            <p class="text-gray-600">
                                Arvéa Nature propose des produits cosmétiques naturels et bio, incluant :
                            </p>
                            <ul class="text-gray-600 space-y-2">
                                <li>• Produits de soin du visage et du corps</li>
                                <li>• Maquillage naturel</li>
                                <li>• Soins capillaires</li>
                                <li>• Parfums et eaux de toilette</li>
                                <li>• Accessoires de beauté</li>
                            </ul>
                            <p class="text-gray-600">
                                Tous nos produits sont conformes aux réglementations européennes en vigueur.
                            </p>
                        </div>
                    </div>

                    <!-- Orders -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            3. Commandes
                        </h3>
                        <div class="space-y-4">
                            <h4 class="font-semibold text-gray-800">Passation de commande</h4>
                            <ul class="text-gray-600 space-y-2">
                                <li>• Vous devez être majeur pour passer commande</li>
                                <li>• Les informations fournies doivent être exactes et complètes</li>
                                <li>• La commande est confirmée par email</li>
                                <li>• Nous nous réservons le droit de refuser une commande</li>
                            </ul>
                            
                            <h4 class="font-semibold text-gray-800">Prix et paiement</h4>
                            <ul class="text-gray-600 space-y-2">
                                                                 <li>• Les prix sont exprimés en FCFA TTC</li>
                                <li>• Les frais de livraison s'ajoutent au prix des produits</li>
                                <li>• Paiement sécurisé par carte bancaire ou PayPal</li>
                                <li>• La facture est disponible dans votre espace client</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Delivery -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            4. Livraison
                        </h3>
                        <div class="space-y-4">
                            <h4 class="font-semibold text-gray-800">Délais de livraison</h4>
                                                         <ul class="text-gray-600 space-y-2">
                                 <li>• Côte d'Ivoire : 2-3 jours ouvrés</li>
                                 <li>• Afrique de l'Ouest : 3-5 jours ouvrés</li>
                                 <li>• International : 7-12 jours ouvrés</li>
                             </ul>
                            
                            <h4 class="font-semibold text-gray-800">Frais de livraison</h4>
                            <ul class="text-gray-600 space-y-2">
                                                        <li>• Gratuit dès 30.000 FCFA d'achat</li>
                        <li>• Côte d'Ivoire : 3.000 FCFA</li>
                        <li>• Afrique de l'Ouest : 5.000 FCFA</li>
                        <li>• International : 10.000 FCFA</li>
                            </ul>
                            
                            <p class="text-gray-600">
                                Les délais sont donnés à titre indicatif. Nous ne pouvons être tenus responsables 
                                des retards dus aux transporteurs.
                            </p>
                        </div>
                    </div>

                    <!-- Returns -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            5. Retours et remboursements
                        </h3>
                        <div class="space-y-4">
                            <h4 class="font-semibold text-gray-800">Droit de rétractation</h4>
                            <p class="text-gray-600">
                                Vous disposez d'un délai de 30 jours à compter de la réception pour retourner 
                                un produit non utilisé dans son emballage d'origine.
                            </p>
                            
                            <h4 class="font-semibold text-gray-800">Produits exclus du retour</h4>
                            <ul class="text-gray-600 space-y-2">
                                <li>• Produits personnalisés</li>
                                <li>• Produits d'hygiène intime</li>
                                <li>• Produits ouverts ou utilisés</li>
                                <li>• Produits en promotion finale</li>
                            </ul>
                            
                            <h4 class="font-semibold text-gray-800">Remboursement</h4>
                            <p class="text-gray-600">
                                Le remboursement sera effectué sous 5 jours ouvrés après réception du retour, 
                                sur le mode de paiement utilisé. Les frais de livraison initiaux ne sont pas remboursés.
                            </p>
                        </div>
                    </div>

                    <!-- Intellectual Property -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            6. Propriété intellectuelle
                        </h3>
                        <p class="text-gray-600">
                            L'ensemble du contenu de ce site (textes, images, logos, marques) est protégé 
                            par les droits de propriété intellectuelle. Toute reproduction ou représentation 
                            sans autorisation préalable est interdite.
                        </p>
                    </div>

                    <!-- Liability -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            7. Responsabilité
                        </h3>
                        <div class="space-y-4">
                            <p class="text-gray-600">
                                Arvéa Nature s'efforce de fournir des informations exactes mais ne peut garantir 
                                l'exactitude complète de toutes les informations du site.
                            </p>
                            <p class="text-gray-600">
                                Notre responsabilité est limitée au montant de votre commande, sauf en cas de 
                                faute intentionnelle ou de négligence grave.
                            </p>
                        </div>
                    </div>

                    <!-- Applicable Law -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            8. Droit applicable et juridiction
                        </h3>
                        <p class="text-gray-600">
                            Les présentes conditions sont régies par le droit français. En cas de litige, 
                            les tribunaux français seront seuls compétents.
                        </p>
                    </div>

                    <!-- Contact -->
                    <div class="card p-8">
                        <h3 class="text-xl font-semibold text-[#7a6b5f] mb-4">
                            9. Contact
                        </h3>
                        <p class="text-gray-600 mb-4">
                            Pour toute question concernant ces conditions générales :
                        </p>
                                                 <div class="space-y-2 text-gray-600">
                             <p>Email : <a href="mailto:legal@arvea-nature.com" class="text-[#7a6b5f] hover:underline">legal@arvea-nature.com</a></p>
                             <p>Téléphone : <a href="tel:+2252722495678" class="text-[#7a6b5f] hover:underline">+225 27 22 49 56 78</a></p>
                             <p>Adresse : 123 Avenue des F.A.N, Cocody, Abidjan, Côte d'Ivoire</p>
                         </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
