 <?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Página de Deportes</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            margin: 0;
            padding: 0;
            color: #333;
        }

        header {
            background-color: rgba(0,0,0,0.7);
            color: white;
            padding: 20px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 2em;
        }

        nav {
            background-color: #ffffffcc;
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 10px;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            color: #1e3c72;
            font-weight: bold;
        }

        nav a:hover {
            color: #2a5298;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffffdd;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        section {
            margin-bottom: 30px;
        }

        section h2 {
            color: #1e3c72;
            border-bottom: 2px solid #2a5298;
            padding-bottom: 5px;
        }

        section img {
            max-width: 400px;   /* ancho máximo */
    height: auto;       /* mantiene proporción */
    display: block;
    margin: 10px 0;
    border-radius: 10px;
        }

        ul {
            line-height: 1.6;
        }

        footer {
            text-align: center;
            padding: 15px;
            background-color: rgba(0,0,0,0.7);
            color: white;
            margin-top: 20px;
        }

        .logout-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #1e3c72;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .logout-btn:hover {
            background-color: #2a5298;
        }
    </style>
</head>
<body>
    <header>
        <h1>Bienvenido <?php echo htmlspecialchars($_SESSION["usuario"]); ?> a Deportes</h1>
        <p>Explora noticias, curiosidades y datos interesantes de tus deportes favoritos</p>
    </header>

    <nav>
        <a href="#futbol">Fútbol</a>
        <a href="#baloncesto">Baloncesto</a>
        <a href="#tenis">Tenis</a>
        <a href="#natacion">Natación</a>
        <a href="#ciclismo">Ciclismo</a>
        <a href="#atletismo">Atletismo</a>
        <a href="#gimnasia">Gimnasia</a>
        <a href="#otros">Otros</a>
    </nav>

    <div class="container">
        <section id="futbol">
            <h2>⚽ Fútbol</h2>
            <img src="https://upload.wikimedia.org/wikipedia/commons/4/42/Football_in_Bloomington%2C_Indiana%2C_1995.jpg" alt="Fútbol">
            <p>El fútbol es el deporte más popular del mundo. Puedes seguir resultados, tablas de clasificación y noticias sobre ligas europeas, la Copa del Mundo y torneos locales.</p>
            <ul>
                <li>Últimos resultados: Real Madrid 2-1 Barcelona</li>
                <li>Top goleadores: Lionel Messi, Kylian Mbappé, Erling Haaland</li>
                <li>Próximos partidos importantes: Champions League, Europa League</li>
                <li>Curiosidad: El primer partido de fútbol registrado fue en 1863 en Inglaterra.</li>
            </ul>
        </section>

        <section id="baloncesto">
            <h2>🏀 Baloncesto</h2>
            <img src="https://i.pinimg.com/474x/96/99/85/9699850b7be1f258492ef1bd9e9d08be.jpg" alt="Baloncesto">
            <p>Noticias y estadísticas de la NBA, Euroliga y ligas locales. Conoce a los jugadores estrella y los próximos torneos.</p>
            <ul>
                <li>Últimos resultados: Lakers 102-98 Celtics</li>
                <li>Top jugadores: LeBron James, Giannis Antetokounmpo</li>
                <li>Próximos eventos: All-Star Game, playoffs NBA</li>
                <li>Curiosidad: El baloncesto fue inventado en 1891 por James Naismith.</li>
            </ul>
        </section>

        <section id="tenis">
            <h2>🎾 Tenis</h2>
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/9/94/2013_Australian_Open_-_Guillaume_Rufin.jpg/1200px-2013_Australian_Open_-_Guillaume_Rufin.jpg" alt="Tenis">
            <p>Mantente al día con torneos Grand Slam, rankings ATP y WTA, y noticias de los mejores tenistas del mundo.</p>
            <ul>
                <li>Ranking ATP: Novak Djokovic, Carlos Alcaraz</li>
                <li>Ranking WTA: Iga Świątek, Ons Jabeur</li>
                <li>Próximos torneos: Wimbledon, US Open</li>
                <li>Curiosidad: El tenis moderno se originó en Inglaterra en el siglo XIX.</li>
            </ul>
        </section>

        <section id="natacion">
            <h2>🏊 Natación</h2>
            <img src="https://media.istockphoto.com/id/487264370/es/foto/hembra-frestyle-nadador.jpg?s=612x612&w=0&k=20&c=Tq1rCZ70OXo6R-h0KoDHv2XFu-orDl4j7IfHnI4bhvI=" alt="Natación">
            <p>Competiciones de natación, récords mundiales y eventos olímpicos.</p>
            <ul>
                <li>Próximos campeonatos mundiales y regionales</li>
                <li>Récords actuales: César Cielo, Katie Ledecky</li>
                <li>Curiosidad: La natación es uno de los deportes más completos para la salud física.</li>
            </ul>
        </section>

        <section id="ciclismo">
            <h2>🚴 Ciclismo</h2>
            <img src="https://upload.wikimedia.org/wikipedia/commons/0/05/Military_cyclists_in_pace_line.jpg" alt="Ciclismo">
            <p>Competiciones de ruta, montaña y BMX a nivel internacional.</p>
            <ul>
                <li>Eventos principales: Tour de Francia, Giro de Italia, Vuelta a España</li>
                <li>Top ciclistas: Tadej Pogačar, Primož Roglič</li>
                <li>Curiosidad: El ciclismo se popularizó en Europa en el siglo XIX.</li>
            </ul>
        </section>

        <section id="atletismo">
            <h2>🏃 Atletismo</h2>
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcS7KJRJs-QpmDl5BzEbqpXPdFHurffP781RbA&s" alt="Atletismo">
            <p>Pruebas de pista, campo y eventos combinados en competiciones olímpicas y mundiales.</p>
            <ul>
                <li>Eventos: 100m, 200m, salto de altura, maratón</li>
                <li>Récords mundiales actuales</li>
                <li>Curiosidad: El atletismo es considerado el deporte base de todos los demás deportes.</li>
            </ul>
        </section>

        <section id="gimnasia">
            <h2>🤸 Gimnasia</h2>
            <img src="https://concepto.de/wp-content/uploads/2022/04/gimnasia-artistica-e1649648830816-800x400.jpg" alt="Gimnasia">
            <p>Disciplinas de gimnasia artística, rítmica y trampolín.</p>
            <ul>
                <li>Eventos olímpicos y mundiales</li>
                <li>Gimnastas destacados: Simone Biles, Kohei Uchimura</li>
                <li>Curiosidad: La gimnasia combina fuerza, flexibilidad y coordinación.</li>
            </ul>
        </section>

        <section id="otros">
            <h2>🥋 Otros Deportes</h2>
            <img src="https://www.shutterstock.com/image-photo/creative-collage-depicting-mix-men-260nw-2492320165.jpg" alt="Otros Deportes">
            <p>Incluye deportes como boxeo, artes marciales, surf y deportes extremos.</p>
            <ul>
                <li>Boxeo: campeonatos mundiales y figuras destacadas</li>
                <li>Artes marciales: judo, karate, taekwondo, MMA</li>
                <li>Deportes extremos: skate, surf, escalada</li>
                <li>Curiosidad: Los deportes extremos son una mezcla de habilidad, riesgo y adrenalina.</li>
            </ul>
        </section>

        <a class="logout-btn" href="logout.php">Cerrar sesión</a>
    </div>

    <footer>
        &copy; <?php echo date("Y"); ?> Deportes Online. Todos los derechos reservados.
    </footer>
</body>
</html>