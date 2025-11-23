<?php
    const API_URL = 'https://whenisthenextmcufilm.com/api';
    #Inicializar una nueva sesion de cURL
    $ch = curl_init(API_URL);
    //Indicar que queremos recibir el resultado de la petición y no mostrarla en pantalla
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    /*
     * Y guardamos el resultado
     */
    $result = curl_exec($ch);

    // $result = file_get_contents(API_URL);

    $data = json_decode($result, true);
?>

<head>
    <title>La próxima pelicula de marvel</title>
    <meta charset="UTF-8">
    <!-- Centered viewport -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.classless.min.css"
    >
</head>

<main>
    <section>
        <img src="<?= $data["poster_url"]; ?>" width="300" alt="Poster de <?= $data["title"]; ?>" style="border-radius: 16px"/>
    </section>

    <hgroup>
        <h2><?= $data["title"] . " se estrena en " . $data["days_until"] . " días"?></h2>
        <p><?= "Fecha de estreno: " . $data["release_date"] ?></p>
        <p><?= "La siguiente es: " .$data["following_production"]["title"] ?></p>
    </hgroup>
</main>

<style>
    :root {
        color-scheme: light dark;
    }

    body{
        display: grid;
        place-content: center;
    }

    section{
        display: flex;
        justify-content: center;
        text-align: center;
    }

    hgroup{
        display: flex;
        flex-direction: column;
        justify-content: center;
        text-align: center;
    }

    img {
        margin: 0 auto;
    }

</style>
