<?php
    session_start(); require_once __DIR__ . '/../config/config.php'; ?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Pàgina politiques</title>
    <script type="module" src="http://localhost:5173/@vite/client"></script>
    <script type="module" src="http://localhost:5173/src/js/main.js"></script>
</head>
<body>
    
    <?php
        if (isset($_SESSION["usuari"])) {
            require_once __DIR__ . '/../includes/headerAdmin.php';
        }else{
            require_once __DIR__ . '/../includes/header.php'; 
        }
    ?>
    <main id="politica">
        <h1 id="titolPolitica">Polítiques de la cantina</h1>
        <p id="introPolitica">
            A la Cantina de l'Institut volem que tothom pugui menjar bé, de pressa i amb tranquil·litat.
            Aquestes són les normes bàsiques del servei.
        </p>

        <section id="seccio01">
            <h2 id="titol01">1. Condicions generals</h2>
            <p id="info01" style="width: 600px;">
                El servei de cantina està adreçat a l'alumnat, professorat i personal del centre.
                En fer una comanda, l'usuari accepta aquestes condicions i es compromet a utilitzar el servei
                de forma responsable. Els productes s'ofereixen segons disponibilitat i poden variar segons el dia,
                la temporada o el temps disponible a la cuina.
            </p>
        </section>

        <section id="seccio02">
            <h2 id="titol02">2. Comandes i funcionament</h2>
            <p id="info02">
                Les comandes es fan des de la pàgina de compra del web. Cal revisar el carretó abans de finalitzar
                la comanda i indicar correctament les dades de contacte. Un cop confirmada, la comanda queda
                registrada i es prepara per a la recollida dins de la franja horària corresponent: esmorzar,
                dinar o berenar.
            </p>
        </section>

        <section id="seccio03">
            <h2 id="titol03">3. Preus i pagament</h2>
            <p id="info03">
                Els preus dels productes es mostren a la pàgina de compra i inclouen l'IVA. El pagament es fa
                en el moment de la recollida, a la cantina, amb els mitjans habituals del centre. Si hi ha un
                error en el preu o en el total de la comanda, cal avisar el personal de la cantina abans de
                fer el pagament.
            </p>
        </section>

        <section id="seccio04">
            <h2 id="titol04">4. Recollida i consum</h2>
            <p id="info04">
                Les comandes es recullen al punt de la cantina indicat pel personal. Cal portar el número o
                el resum de la comanda per facilitar la recollida. Es recomana consumir els productes el mateix
                dia i respectar les normes de neteja i convivència dels espais del centre.
            </p>
        </section>

        <section id="seccio05">
            <h2 id="titol05">5. Al·lèrgens i intoleràncies</h2>
            <p id="info05">
                Si tens alguna al·lèrgia, intolerància o necessitat alimentària especial, informa'n el personal
                de la cantina abans de fer la comanda. Tot i que intentem oferir informació clara sobre els
                ingredients, alguns productes es poden elaborar en cuines on es manipulen altres aliments.
                En cas de dubte, tria un producte segur o consulta'ns directament.
            </p>
        </section>

        <section id="seccio06">
            <h2 id="titol06">6. Canvis, devolucions i incidències</h2>
            <p id="info06">
                Qualsevol canvi o cancel·lació s'ha de comunicar tan aviat com sigui possible a la cantina.
                Si un producte arriba en mal estat o no correspon a la comanda, cal informar-ne el mateix dia
                per poder-ho solucionar. No s'acceptaran devolucions de productes ja consumits o manipulats
                sense motiu justificat.
            </p>
        </section>

        <section id="seccio07">
            <h2 id="titol07">7. Privacitat i protecció de dades</h2>
            <p id="info07">
                Les dades que proporciones (nom, telèfon i correu electrònic) s'utilitzen només per gestionar
                la teva comanda i contactar-te si hi ha cap incidència. No es compartiran amb tercers aliens
                al servei i es conservaran únicament durant el temps necessari per complir aquesta finalitat.
            </p>
        </section>

        <section id="seccio08">
            <h2 id="titol08">8. Contacte i modificacions</h2>
            <p id="info08">
                Per a qualsevol dubte, suggeriment o reclamació, pots adreçar-te al personal de la cantina o
                escriure a cantina@iesthosicodina.cat. Aquestes condicions poden actualitzar-se per adaptar-se
                al funcionament del servei; la versió publicada en aquesta pàgina serà sempre la vigent.
            </p>
        </section>
    </main>
    <?php require_once __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>