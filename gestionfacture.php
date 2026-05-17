<?php
include("connexion.php");


if(isset($_POST['ajouter'])) {
    $nf = $_POST['nfacture'];
    $nom = $_POST['nomclient'];
    $date = $_POST['datefacture'];
    
    $ref = $_POST['ref'];
    $des = $_POST['designation'];
    $prix = $_POST['prix'];
    $qte = $_POST['qte'];

    mysqli_query($conn, "INSERT INTO facture VALUES('$nf','$nom','$date')");
    mysqli_query($conn, "INSERT INTO lignefacture (nfacture,refproduit,designation,prixunitaire,quantite) 
                        VALUES('$nf','$ref','$des','$prix','$qte')");

    $message = "Facture $nf ajoutée avec succès !";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion Facture</title>
    <style>
        body { font-family: sans-serif; background: #f0f2f5; padding: 20px; }
        .container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); max-width: 900px; margin: auto; }
        h1 { color: #1a73e8; text-align: center; }
        .alert { background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; font-weight: bold; }
        
        .header-info { display: flex; gap: 20px; margin-bottom: 30px; }
        .form-group { flex: 1; }
        label { display: block; font-size: 13px; font-weight: bold; color: #555; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        
        .invoice-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .invoice-table th { background: #f8f9fa; text-align: left; padding: 12px; border-bottom: 2px solid #1a73e8; }
        .invoice-table td { padding: 10px; border-bottom: 1px solid #eee; }
        
        .footer-section { display: flex; justify-content: flex-end; }
        .totals { width: 250px; }
        .total-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; font-weight: bold; }
        .total-row input { width: 120px; background: #f9f9f9; border: 1px solid #eee; padding: 5px; text-align: right; }
        
        .btn-ok { background: #34a853; color: white; border: none; padding: 5px 15px; border-radius: 4px; cursor: pointer; }
        .btn-add-row { background: #1a73e8; color: white; border: none; width: 30px; height: 30px; border-radius: 50%; font-size: 20px; cursor: pointer; }
        .btn-main { width: 100%; background: #1a73e8; color: white; border: none; padding: 15px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 20px; }
        .action-cell { display: flex; gap: 8px; align-items: center; }
        @media print {
    
    .btn-main, .btn-ok, .btn-add-row, .btn-remove, .action-cell, .alert {
        display: none !important;
    }

    body {
        background: white;
        padding: 0;
    }

    .container {
        box-shadow: none;
        border: none;
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 0;
    }

    .invoice-table th {
        background-color: #f8f9fa !important;
        -webkit-print-color-adjust: exact;
    }
}

    </style>
</head>
<body>

<div class="container">
    <?php if(isset($message)) echo "<div class='alert'>$message</div>"; ?>

    <form method="POST" action="">
        <h1>Saisie Facture</h1>

        <div class="header-info">
            <div class="form-group">
                <label>N° Facture</label>
                <input type="text" name="nfacture" required placeholder="FA-2024-001">
            </div>
            <div class="form-group">
                <label>Nom Client</label>
                <input type="text" name="nomclient" required>
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="datefacture" required>
            </div>
        </div>

        <table class="invoice-table">
            <thead>
                <tr>
                    <th>Réf</th>
                    <th>Désignation</th>
                    <th>PU</th>
                    <th>Qte</th>
                    <th>Montant</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="invoice-body">
                <tr>
                    <td><input type="text" name="ref"></td>
                    <td><input type="text" name="designation"></td>
                    <td><input type="number" name="prix" class="pu" step="0.01"></td>
                    <td><input type="number" name="qte" class="qte"></td>
                    <td><input type="text" class="montant" readonly placeholder="0.00"></td>
                    <td class="action-cell">
                        <button type="button" class="btn-ok">OK</button>
                        <button type="button" class="btn-add-row">+</button>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="footer-section">
            <div class="totals">
                <div class="total-row"><span>HT :</span> <input type="text" id="totalHT" readonly></div>
                <div class="total-row"><span>TVA 20% :</span> <input type="text" id="totalTVA" readonly></div>
                <div class="total-row" style="color:#1a73e8; font-size:1.2em;"><span>TTC :</span> <input type="text" id="totalTTC" readonly style="border:2px solid #1a73e8;"></div>
            </div>
        </div>

        <button type="submit" name="ajouter" class="btn-main">Ajouter Facture</button>
    </form>
</div>
    <button type="button" onclick="window.print();" class="btn-main" style="background-color: #6c757d;">
    Imprimer / PDF
</button>
</div>


<script>
document.addEventListener('click', function (e) {
    

    if (e.target.classList.contains('btn-ok')) {
        const row = e.target.closest('tr');
        const pu = parseFloat(row.querySelector('.pu').value) || 0;
        const qte = parseFloat(row.querySelector('.qte').value) || 0;
        

        const totalLigne = pu * qte;
        row.querySelector('.montant').value = totalLigne.toFixed(2);


        let totalGeneralHT = 0;
        document.querySelectorAll('.montant').forEach(input => {
            totalGeneralHT += parseFloat(input.value) || 0;
        });


        const tva = totalGeneralHT * 0.20;
        const ttc = totalGeneralHT + tva;


        document.getElementById('totalHT').value = totalGeneralHT.toFixed(2) + " DH";
        document.getElementById('totalTVA').value = tva.toFixed(2) + " DH";
        document.getElementById('totalTTC').value = ttc.toFixed(2) + " DH";
    }


    if (e.target.classList.contains('btn-add-row')) {
        const tbody = document.getElementById('invoice-body');
        const newRow = document.createElement('tr');
        
        newRow.innerHTML = `
            <td><input type="text" name="ref"></td>
            <td><input type="text" name="designation"></td>
            <td><input type="number" name="prix" class="pu" step="0.01"></td>
            <td><input type="number" name="qte" class="qte"></td>
            <td><input type="text" class="montant" readonly placeholder="0.00"></td>
            <td class="action-cell">
                <button type="button" class="btn-ok">OK</button>
                <button type="button" class="btn-remove" onclick="this.closest('tr').remove()" style="background:#e74c3c;color:white;border:none;border-radius:50%;width:30px;height:30px;cursor:pointer;">-</button>
            </td>
        `;
        tbody.appendChild(newRow);
    }
});

function imprimerFacture() {
    window.print();
}

</script>
</body>
</html>