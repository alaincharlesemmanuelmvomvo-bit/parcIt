<?php 
require_once "../util.php";
require_once "../index.php";
# Affichage du nom et du prénom de l'utilisateur
$id_utilisateur = $_SESSION["id_utilisateur"];
$statementInfoUtilisateur = $pdo->prepare("SELECT nom, prenom, role FROM utilisateurs WHERE id = :id_utilisateur");
$statementInfoUtilisateur->execute([
    ':id_utilisateur' => $id_utilisateur
]);
$resultatInfoUtilisateur = $statementInfoUtilisateur->fetch(PDO::FETCH_ASSOC);
if (!$resultatInfoUtilisateur) {
    die("Utilisateur introuvable.");
}
$nom = $resultatInfoUtilisateur["nom"];
$prenom = $resultatInfoUtilisateur["prenom"];
$role = $resultatInfoUtilisateur["role"];
$classes_statut = [
    "en_service" => "status-en-service",
    "en_panne" => "status-en-panne",
    "en_stock" => "status-en-stock",
    "aucun" => "status-aucun"
];
$presentation = $nom . " " . $prenom;
$active = "Dashboard";
$materiels_status = $pdo->query("SELECT statut, COUNT(*) AS total FROM materiels GROUP BY statut; ");
$totaux_materiels = [
    "en_service" => 0,
    "en_panne" => 0,
    "en_stock" => 0,
    "aucun" => 0
];
foreach($materiels_status->fetchAll(PDO::FETCH_ASSOC) as $ligne){
    $totaux_materiels[$ligne["statut"]] = $ligne["total"];
}
// recuperation des données pour le graphique le nomnbre de matériels par type de matériel
$materiels_par_type = $pdo->query("SELECT types_materiels.nom_type AS type , count(materiels.id_materiel) as total from materiels left join types_materiels on materiels.id_type_materiel = types_materiels.id_type_materiel group by types_materiels.nom_type");
$materiels_par_type_data = [];
foreach($materiels_par_type->fetchAll(PDO::FETCH_ASSOC) as $ligne){
    $materiels_par_type_data[$ligne["type"]] = $ligne["total"];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="../materialsFonts/fonts.css">
    <link rel="stylesheet" href="dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
    <script src="../script.js" defer></script>
</head>
<body>
    <div class="app">
        <?php if($role === "administrateur"){
            require_once "../includes/layout.php";
        } else {
            require_once "../includes/layoutDirection.php";
        } ?>
        <main class="main-content">
            <h1>Dashboard</h1>
            <div class="container-details">
                <h1>Status des différents matériels</h1>
                <main class="block1">
                    <div class="service">
                        <h5>En service</h5>
                        <span class="material-symbols-outlined">check_circle</span>
                    </div>
                    <h4><?= $totaux_materiels["en_service"]; ?></h4>
                    <p>Matériels opérationnels</p>
                </main>
                <main class="block2">
                    <div class="stock">
                        <h5>En stock</h5>
                        <span class="material-symbols-outlined">inventory_2</span>
                    </div>
                    <h4><?= $totaux_materiels["en_stock"] ;?></h4>
                    <p>Matériels en stock (affecté à un service)</p>
                </main>
                <main class="block3">
                    <div class="panne">
                        <h5>En panne</h5>
                        <span class="material-symbols-outlined">warning</span>
                    </div>
                    <h4><?= $totaux_materiels["en_panne"] ;?></h4>
                    <p>Matériels en panne </p>
                </main>
                <main class="block4">
                    <div class="aucun">
                        <h5>Non repertorié à un service</h5>
                        <span class="material-symbols-outlined">help_outline</span>
                    </div>
                    <h4><?= $totaux_materiels["aucun"]; ?></h4>
                    <p>Aucun</p>
                </main>
            </div>
            <div class="graphique">
                <h1>Graphique des matériels</h1>
                <canvas id="materielsChart"></canvas>
                <div class="alertes">
                    <h2>Listes des alertes</h2>
                    <div class="alertes-livraisons">
                        <h4>
                            Livraisons en attente :
                        </h4>
                        <p>Livraisons qui n'ont pas encore été traitées</p>
                        <span class="material-symbols-outlined">notifications</span>
                        <h4>
                            <?php 
                            $alertes_livraisons = $pdo->query("SELECT COUNT(*) AS total FROM livraisons WHERE statut = 'en_attente'");
                            $total_alertes_livraisons = $alertes_livraisons->fetch(PDO::FETCH_ASSOC);
                            echo $total_alertes_livraisons["total"] ;
                            ?>
                        </h4>
                    </div>
                    <div class="alertes-intervention">
                        <h4>
                            Interventions en attente :
                        </h4>
                        <p>Interventions qui n'ont pas encore été traitées</p>
                        <span class="material-symbols-outlined">notifications</span>
                        <h4>
                            <?php 
                            $alertes_interventions = $pdo->query("SELECT COUNT(*) AS total FROM interventions WHERE statut = 'en_attente'");
                            $total_alertes_interventions = $alertes_interventions->fetch(PDO::FETCH_ASSOC);
                            echo $total_alertes_interventions["total"] ;
                            ?>
                        </h4>
                    </div>
                </div>
            </div>
            <div class="materiels-acquisition">
                <h1>Matériels qui ont été acquis les 30 derniers jours</h1>
                <div class="materiels-acquisition-list">
                    <table border="1">
                        <thead>
                            <tr>
                                <th>Marque du matériel</th>
                                <th>Modèle du matériel</th>
                                <th>Code inventaire du matériel</th>
                                <th>Date d'acquisition du matériel</th>
                                <th>Prix d'acquisition du matériel</th>
                                <th>Statut du matériel</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $materiels_acquis = $pdo->query("SELECT * FROM materiels WHERE date_acquisition >= current_timestamp - interval 1 month order by date_acquisition desc limit 10");
                            while ($materiel = $materiels_acquis->fetch(PDO::FETCH_ASSOC)) {
                                echo "<tr>";
                                echo "<td>" . $materiel["marque"] . "</td>";
                                echo "<td>" . $materiel["modele"] . "</td>";
                                echo "<td>" . $materiel["code_inventaire"] . "</td>";
                                echo "<td>" . $materiel["date_acquisition"] . "</td>";
                                echo "<td>" . $materiel["prix_acquisition"] . "</td>";
                                $statut = $materiel["statut"];
                                $classe_statut = $classes_statut[$statut] ?? "status-inconnu";
                                echo "<td><span class=\"status-badge " . $classe_statut . "\">" . htmlspecialchars($statut, ENT_QUOTES, "UTF-8") . "</span></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="last-checkpoint">
                <h2>Listes des matériels qui ont été en panne les 30 derniers jours</h2>
                <div class="last-checkpoint-list">
                    <table border="1">
                        <thead>
                            <tr>
                                <th>Marque du matériel</th>
                                <th>Modèle du matériel</th>
                                <th>Code inventaire du matériel</th>
                                <th>Date de la dernière panne du matériel</th>
                                <th>Prix d'acquisition du matériel</th>
                                <th>Statut du matériel</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $materiels_pannes = $pdo->query("SELECT * FROM materiels WHERE date_acquisition >= current_timestamp - interval 1 month and statut = 'en_panne' order by date_acquisition desc limit 10");
                            while ($materiel = $materiels_pannes->fetch(PDO::FETCH_ASSOC)) {
                                echo "<tr>";
                                echo "<td>" . $materiel["marque"] . "</td>";
                                echo "<td>" . $materiel["modele"] . "</td>";
                                echo "<td>" . $materiel["code_inventaire"] . "</td>";
                                echo "<td>" . $materiel["date_acquisition"] . "</td>";
                                echo "<td>" . $materiel["prix_acquisition"] . "</td>";
                                $statut = $materiel["statut"];
                                $classe_statut = $classes_statut[$statut] ?? "status-inconnu";
                                echo "<td><span class=\"status-badge " . $classe_statut . "\">" . htmlspecialchars($statut, ENT_QUOTES, "UTF-8") . "</span></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <h2>Listes des matériels qui ont été en service les 30 derniers jours</h2>
                <div class="last-checkpoint-list">
                    <table border="1">
                        <thead>
                            <tr>
                                <th>Marque du matériel</th>
                                <th>Modèle du matériel</th>
                                <th>Code inventaire du matériel</th>
                                <th>Date de la dernière mise en service du matériel</th>
                                <th>Prix d'acquisition du matériel</th>
                                <th>Statut du matériel</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $materiels_service = $pdo->query("SELECT * FROM materiels WHERE date_acquisition >= current_timestamp - interval 1 month and statut = 'en_service' order by date_acquisition desc limit 10");
                            while ($materiel = $materiels_service->fetch(PDO::FETCH_ASSOC)) {
                                echo "<tr>";
                                echo "<td>" . $materiel["marque"] . "</td>";
                                echo "<td>" . $materiel["modele"] . "</td>";
                                echo "<td>" . $materiel["code_inventaire"] . "</td>";
                                echo "<td>" . $materiel["date_acquisition"] . "</td>";
                                echo "<td>" . $materiel["prix_acquisition"] . "</td>";
                                $statut = $materiel["statut"];
                                $classe_statut = $classes_statut[$statut] ?? "status-inconnu";
                                echo "<td><span class=\"status-badge " . $classe_statut . "\">" . htmlspecialchars($statut, ENT_QUOTES, "UTF-8") . "</span></td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
            </div>
            </div>
        </main>
    </div>
    <script>
    const canvas = document.getElementById("materielsChart");

    const nomsTypes = Object.keys(repartitionMateriels);
    const quantites = Object.values(repartitionMateriels);

    const couleurs = [
        "#3B82F6",
        "#10B981",
        "#F59E0B",
        "#EF4444",
        "#8B5CF6",
        "#06B6D4",
        "#EC4899",
        "#64748B"
    ];

    new Chart(canvas, {
        type: "doughnut",

        data: {
            labels: nomsTypes,

            datasets: [{
                label: "Nombre de matériels",
                data: quantites,
                backgroundColor: nomsTypes.map(
                    (_, index) => couleurs[index % couleurs.length]
                ),
                borderColor: "#FFFFFF",
                borderWidth: 3,
                hoverOffset: 8
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            cutout: "65%",

            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                },

                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + " : " + context.raw;
                        }
                    }
                }
            }
        }
    });
    </script>
</body>
</html>