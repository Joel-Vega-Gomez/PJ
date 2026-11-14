<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Pàgina Finalització</title>
</head>
<body>
    <!-- Header -->
    <h2 id="titol"></h2>
    <p id="descripcio"></p>

    <div id="resumTicket">
        <p id="resumTicket"></p>
        <p id="dataIHora"></p>
        <table id="taulaTicket">
            <tr>
                <td>Producte</td>
                <td>Quantitat</td>
                <td>Preu</td>
                <td>Subtotal</td>
            </tr>
            <!-- tr*3>td#producte+td#quantitat+td#preu+td#subtotal -->
            <tr>
                <td id="producte"></td>
                <td id="quantitat"></td>
                <td id="preu"></td>
                <td id="subtotal"></td>
            </tr>
            <tr>
                <td id="producte"></td>
                <td id="quantitat"></td>
                <td id="preu"></td>
                <td id="subtotal"></td>
            </tr>
            <tr>
                <td id="producte"></td>
                <td id="quantitat"></td>
                <td id="preu"></td>
                <td id="subtotal"></td>
            </tr>
        </table>
    </div>

    <form id="formulariDadesComprador">
        <label>Nom complet</label>
        <input type="text" required>
        
        <label>Telefon</label>
        <input type="tel" required>

        <label>Correu electronic</label>
        <input type="email" required>

        <button>Confirmar comanda</button>
    </form>
    <!-- Footer -->
</body>
</html>