
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Academia Jurídica: plataforma de cursos de formación y estudio del Derecho.">
<title>ACADEMIA JURÍDICA | Plataforma de Cursos</title>

<style>
:root {
    --navy: #101d35;
    --navy2: #192d4d;
    --gold: #c9a44c;
    --gold-light: #f0d58d;
    --white: #ffffff;
    --background: #f3f5f9;
    --text: #25334a;
    --muted: #6b7789;
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: var(--background);
    color: var(--text);
    line-height: 1.6;
}

header {
    background: linear-gradient(120deg, var(--navy), var(--navy2));
    color: white;
    padding: 22px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    border-bottom: 4px solid var(--gold);
}

.logo {
    display: flex;
    align-items: center;
    gap: 14px;
}

.logo-symbol {
    width: 54px;
    height: 54px;
    border: 2px solid var(--gold);
    border-radius: 50%;
    display: grid;
    place-items: center;
    font-size: 27px;
    color: var(--gold-light);
}

.logo h1 {
    font-size: 22px;
    letter-spacing: 2px;
}

.logo p {
    color: #d4dce8;
    font-size: 12px;
    letter-spacing: 1px;
}

.header-label {
    color: var(--gold-light);
    font-size: 13px;
    letter-spacing: 1px;
}

.hero {
    background:
        linear-gradient(90deg, rgba(10,22,43,.96), rgba(10,22,43,.72)),
        url("https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1800&q=85");
    background-size: cover;
    background-position: center;
    color: white;
    padding: 75px 7%;
}

.hero-content {
    max-width: 850px;
}

.hero .eyebrow {
    color: var(--gold-light);
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 3px;
    font-size: 13px;
}

.hero h2 {
    font-size: clamp(32px, 5vw, 52px);
    line-height: 1.15;
    margin: 15px 0;
}

.hero h2 span {
    color: var(--gold-light);
}

.hero p {
    max-width: 700px;
    color: #e0e6ef;
    font-size: 17px;
}

.hero-line {
    width: 85px;
    height: 4px;
    background: var(--gold);
    margin: 25px 0;
}

main {
    max-width: 1250px;
    margin: auto;
    padding: 48px 25px 70px;
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: end;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.section-heading h2 {
    color: var(--navy);
    font-size: 27px;
}

.section-heading p {
    color: var(--muted);
    margin-top: 4px;
}

.course-count {
    color: #80601b;
    background: #f7edcf;
    border: 1px solid #e7d49e;
    border-radius: 20px;
    padding: 7px 15px;
    font-size: 13px;
    font-weight: bold;
}

.search-box {
    margin-bottom: 30px;
}

.search-box input {
    width: 100%;
    padding: 16px 20px;
    border: 1px solid #d7deea;
    border-radius: 10px;
    font-size: 15px;
    outline: none;
    background: white;
    box-shadow: 0 3px 12px rgba(16,29,53,.04);
}

.search-box input:focus {
    border-color: var(--gold);
    box-shadow: 0 0 0 3px rgba(201,164,76,.15);
}

.course-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 25px;
}

.course-card {
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 6px 22px rgba(16,29,53,.08);
    border: 1px solid #e6eaf0;
    transition: transform .25s, box-shadow .25s;
    display: flex;
    flex-direction: column;
}

.course-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 13px 30px rgba(16,29,53,.14);
}

.course-image {
    height: 205px;
    position: relative;
    overflow: hidden;
    background: var(--navy);
}

.course-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .4s;
}

.course-card:hover .course-image img {
    transform: scale(1.05);
}

.course-number {
    position: absolute;
    top: 14px;
    left: 14px;
    background: var(--gold);
    color: #18233a;
    padding: 6px 12px;
    border-radius: 5px;
    font-size: 12px;
    font-weight: bold;
}

.course-content {
    padding: 23px;
    display: flex;
    flex-direction: column;
    flex: 1;
}

.course-category {
    color: #967126;
    text-transform: uppercase;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1.5px;
}

.course-content h3 {
    color: var(--navy);
    font-size: 21px;
    line-height: 1.3;
    margin: 9px 0 12px;
}

.course-content p {
    color: var(--muted);
    font-size: 14px;
    margin-bottom: 20px;
    flex: 1;
}

.course-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    color: #66758a;
    font-size: 12px;
    border-top: 1px solid #edf0f4;
    padding-top: 14px;
    margin-bottom: 18px;
}

.course-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
    text-decoration: none;
    text-align: center;
    padding: 11px 17px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: bold;
    transition: .2s;
}

.btn-primary {
    background: var(--navy);
    color: white;
    flex: 1;
}

.btn-primary:hover {
    background: #29466f;
}

.btn-secondary {
    color: #80601b;
    border: 1px solid #d8c18a;
    background: #fffdf8;
}

.btn-secondary:hover {
    background: #f8efd9;
}

.empty-message {
    display: none;
    text-align: center;
    color: var(--muted);
    background: white;
    padding: 30px;
    border-radius: 10px;
    margin-top: 15px;
}

.info-section {
    margin-top: 55px;
    background: linear-gradient(120deg, var(--navy), #243d62);
    border-radius: 14px;
    padding: 35px;
    color: white;
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 25px;
    align-items: center;
}

.info-section h2 {
    color: var(--gold-light);
    margin-bottom: 10px;
}

.info-section p {
    color: #e0e6ef;
    font-size: 14px;
}

.info-highlight {
    border-left: 3px solid var(--gold);
    padding-left: 20px;
}

.info-highlight strong {
    display: block;
    font-size: 28px;
    color: var(--gold-light);
}

footer {
    background: #0b1528;
    color: #bdc7d6;
    padding: 28px 7%;
    text-align: center;
    font-size: 13px;
    border-top: 3px solid var(--gold);
}

footer strong {
    color: var(--gold-light);
}

@media (max-width: 750px) {
    .course-grid {
        grid-template-columns: 1fr;
    }

    .info-section {
        grid-template-columns: 1fr;
    }

    .hero {
        padding: 55px 7%;
    }

    header {
        padding: 18px 5%;
    }

    .header-label {
        display: none;
    }
}

@media (max-width: 420px) {
    .logo h1 {
        font-size: 18px;
    }

    .course-content {
        padding: 18px;
    }

    .course-actions {
        flex-direction: column;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">
        <div class="logo-symbol">⚖</div>
        <div>
            <h1>ACADEMIA JURÍDICA Y DE COMPUTACIÓN</h1>
            <p>FORMACIÓN · TECNOLOGÍA · CONOCIMIENTO</p>
        </div>
    </div>
    <div class="header-label">PLATAFORMA DE FORMACIÓN PROFESIONAL</div>
</header>

<section class="hero">
    <div class="hero-content">
        <div class="eyebrow">Centro de estudios jurídicos </div>
        <h2>El conocimiento del Derecho comienza con una <span>buena formación.</span></h2>
        <div class="hero-line"></div>
        <p>
            Bienvenido a Academia Jurídica, un espacio de aprendizaje
            dedicado al estudio de las distintas ramas del Derecho,
            el desarrollo de habilidades profesionales y la formación jurídica.
        </p>
    </div>
</section>

<main>
    <section class="section-heading">
        <div>
            <h2>Cursos de Derecho</h2>
            <p>Formación profesional en las distintas ramas del Derecho.</p>
        </div>
        <div class="course-count">4 CURSOS JURÍDICOS</div>
    </section>

    <div class="search-box">
        <input
            type="search"
            id="courseSearch"
            placeholder="Buscar un curso por nombre o materia..."
            aria-label="Buscar cursos"
        >
    </div>

    <section class="course-grid" id="courseGrid">

        <!-- CURSO 1 -->
        <article class="course-card" data-search="redacción demandas civiles familiares derecho procesal escritos judiciales">
            <div class="course-image">
                <img
                    src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1000&q=85"
                    alt="Libros jurídicos y balanza de justicia"
                    loading="lazy"
                >
                <span class="course-number">CURSO 01</span>
            </div>
            <div class="course-content">
                <span class="course-category">Derecho civil y familiar</span>
                <h3>Redacción de Demandas Civiles y Familiares</h3>
                <p>
                    Aprende los fundamentos de la redacción jurídica,
                    estructura de demandas, prestaciones, hechos,
                    fundamentos de Derecho, pruebas y peticiones judiciales.
                </p>
                <div class="course-meta">
                    <span>📚 20 capítulos</span>
                    <span>⚖ Formación jurídica</span>
                </div>
                <div class="course-actions">
                    <a class="btn btn-primary" href="acceso.php?curso=demandas">
                        Entrar al curso →
                    </a>
                </div>
            </div>
        </article>

        <!-- CURSO 2 -->
        <article class="course-card" data-search="derecho laboral trabajo trabajadores patrones contratos despido">
            <div class="course-image">
                <img
                    src="https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1000&q=85"
                    alt="Documentos y trabajo jurídico"
                    loading="lazy"
                >
                <span class="course-number">CURSO 02</span>
            </div>
            <div class="course-content">
                <span class="course-category">Derecho del trabajo</span>
                <h3>Derecho Laboral</h3>
                <p>
                    Estudia las relaciones entre trabajadores y patrones,
                    contratos laborales, jornadas, salarios, prestaciones,
                    terminación de la relación de trabajo y procedimientos laborales.
                </p>
                <div class="course-meta">
                    <span>📚 Curso de especialidad</span>
                    <span>⚖ Área laboral</span>
                </div>
                <div class="course-actions">
                    <a class="btn btn-primary" href="acceso.php?curso=laboral">
                        Entrar al curso →
                    </a>
                    <a class="btn btn-secondary"
                       href="https://edutin.com/curso-de-derecho-laboral-4372"
                       target="_blank" rel="noopener noreferrer">
                        Referencia
                    </a>
                </div>
            </div>
        </article>

        <!-- CURSO 3 -->
        <article class="course-card" data-search="derecho familiar matrimonio divorcio alimentos custodia patria potestad sucesiones">
            <div class="course-image">
                <img
                    src="https://images.unsplash.com/photo-1478146896981-b80fe463b330?auto=format&fit=crop&w=1000&q=85"
                    alt="Familia y documentos"
                    loading="lazy"
                >
                <span class="course-number">CURSO 03</span>
            </div>
            <div class="course-content">
                <span class="course-category">Derecho de familia</span>
                <h3>Derecho Familiar</h3>
                <p>
                    Conoce las instituciones jurídicas de la familia,
                    matrimonio, divorcio, alimentos, guarda y custodia,
                    patria potestad, convivencia y sucesiones.
                </p>
                <div class="course-meta">
                    <span>📚 Curso de especialidad</span>
                    <span>⚖ Área familiar</span>
                </div>
                <div class="course-actions">
                    <a class="btn btn-primary" href="acceso.php?curso=familiar">
                        Entrar al curso →
                    </a>
                    <a class="btn btn-secondary"
                       href="https://edutin.com/curso-de-derecho-familiar-3503"
                       target="_blank" rel="noopener noreferrer">
                        Referencia
                    </a>
                </div>
            </div>
        </article>

        <!-- CURSO 4 -->
        <article class="course-card" data-search="derecho penal delitos penas proceso penal criminal justicia">
            <div class="course-image">
                <img
                    src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1000&q=85"
                    alt="Justicia y libros de Derecho"
                    loading="lazy"
                >
                <span class="course-number">CURSO 04</span>
            </div>
            <div class="course-content">
                <span class="course-category">Derecho penal</span>
                <h3>Derecho Penal</h3>
                <p>
                    Estudia los principios del Derecho Penal, teoría del delito,
                    sujetos, elementos del delito, penas, medidas de seguridad
                    y fundamentos del procedimiento penal.
                </p>
                <div class="course-meta">
                    <span>📚 Curso de especialidad</span>
                    <span>⚖ Área penal</span>
                </div>
                <div class="course-actions">
                    <a class="btn btn-primary" href="acceso.php?curso=penal">
                        Entrar al curso →
                    </a>
                    <a class="btn btn-secondary"
                       href="https://edutin.com/curso-de-derecho-penal-4378"
                       target="_blank" rel="noopener noreferrer">
                        Referencia
                    </a>
                </div>
            </div>
        </article>

    </section>




    <div class="empty-message" id="emptyMessage">
        No se encontraron cursos con ese nombre. Intenta con otra palabra.
    </div>


    <!-- ACADEMIA DE COMPUTACIÓN -->
    <section class="section-heading" style="margin-top:55px;">
        <div>
            <h2>Curso de Computación</h2>
            <p>Aprende informática y herramientas digitales desde los fundamentos hasta el nivel avanzado.</p>
        </div>
        <div class="course-count">5 CURSOS DE COMPUTACIÓN</div>
    </section>

    <section class="course-grid" id="computingGrid">

        <!-- CURSO 05: WINDOWS -->
        <article class="course-card" data-search="windows sistema operativo computadora informática archivos configuración">
            <div class="course-image">
                <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1000&q=85" alt="Computadora y tecnología">
                <span class="course-number">CURSO 05</span>
            </div>
            <div class="course-content">
                <span class="course-category">Sistemas operativos</span>
                <h3>Windows</h3>
                <p>Aprende a utilizar Windows, administrar archivos, configurar el sistema, instalar programas, proteger tu equipo y solucionar problemas.</p>
                <div class="course-meta">
                    <span>💻 Nivel avanzado</span>
                    <span>📚 Curso práctico</span>
                </div>
                <div class="course-actions">
                    <a class="btn btn-primary" href="acceso.php?curso=windows">Entrar al curso →</a>
                </div>
            </div>
        </article>

        <!-- CURSO 06: WORD -->
        <article class="course-card" data-search="word microsoft documentos textos redacción formato cartas informes">
            <div class="course-image">
                <img src="https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=1000&q=85" alt="Documentos y escritura">
                <span class="course-number">CURSO 06</span>
            </div>
            <div class="course-content">
                <span class="course-category">Ofimática profesional</span>
                <h3>Microsoft Word</h3>
                <p>Domina documentos profesionales, estilos, índices automáticos, tablas, correspondencia, formularios y herramientas avanzadas de edición.</p>
                <div class="course-meta">
                    <span>📝 Nivel avanzado</span>
                    <span>📚 Curso práctico</span>
                </div>
                <div class="course-actions">
                    <a class="btn btn-primary" href="acceso.php?curso=word">Entrar al curso →</a>
                </div>
            </div>
        </article>

        <!-- CURSO 07: EXCEL -->
        <article class="course-card" data-search="excel microsoft hojas calculo formulas funciones macros tablas dinamicas">
            <div class="course-image">
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1000&q=85" alt="Análisis de datos">
                <span class="course-number">CURSO 07</span>
            </div>
            <div class="course-content">
                <span class="course-category">Análisis y cálculo</span>
                <h3>Microsoft Excel</h3>
                <p>Aprende fórmulas, funciones, tablas dinámicas, gráficos, validación de datos, macros y automatización de hojas de cálculo.</p>
                <div class="course-meta">
                    <span>📊 Nivel avanzado</span>
                    <span>📚 Curso práctico</span>
                </div>
                <div class="course-actions">
                    <a class="btn btn-primary" href="acceso.php?curso=excel">Entrar al curso →</a>
                </div>
            </div>
        </article>

        <!-- CURSO 08: ACCESS -->
        <article class="course-card" data-search="access microsoft bases datos tablas consultas formularios informes">
            <div class="course-image">
                <img src="https://images.unsplash.com/photo-1544383835-bda2bc66a55d?auto=format&fit=crop&w=1000&q=85" alt="Bases de datos">
                <span class="course-number">CURSO 08</span>
            </div>
            <div class="course-content">
                <span class="course-category">Bases de datos</span>
                <h3>Microsoft Access</h3>
                <p>Diseña bases de datos, tablas, relaciones, consultas, formularios, informes y sistemas para administrar información.</p>
                <div class="course-meta">
                    <span>🗄️ Nivel avanzado</span>
                    <span>📚 Curso práctico</span>
                </div>
                <div class="course-actions">
                    <a class="btn btn-primary" href="acceso.php?curso=access">Entrar al curso →</a>
                </div>
            </div>
        </article>

        <!-- CURSO 09: POWERPOINT -->
        <article class="course-card" data-search="powerpoint microsoft presentaciones diapositivas animaciones transiciones">
            <div class="course-image">
                <img src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1000&q=85" alt="Presentaciones profesionales">
                <span class="course-number">CURSO 09</span>
            </div>
            <div class="course-content">
                <span class="course-category">Presentaciones profesionales</span>
                <h3>Microsoft PowerPoint</h3>
                <p>Crea presentaciones profesionales con diseños, imágenes, transiciones, animaciones, movimientos y exposiciones multimedia.</p>
                <div class="course-meta">
                    <span>🎞️ Nivel avanzado</span>
                    <span>📚 Curso práctico</span>
                </div>
                <div class="course-actions">
                    <a class="btn btn-primary" href="acceso.php?curso=powerpoint">Entrar al curso →</a>
                </div>
            </div>
        </article>

    </section>



    <section class="info-section">
        <div>
            <h2>Formación profesional continua</h2>
            <p>
                El conocimiento y la tecnología comienzan con una buena formación.

Bienvenido a Academia Jurídica y de Computación, un espacio de aprendizaje dedicado al estudio del Derecho, la informática y el desarrollo de habilidades profesionales.
            </p>
        </div>
        <div class="info-highlight">
            <strong>09</strong>
            Cursos disponibles en nuestras dos academias de formación.
        </div>
    </section>
</main>

<footer>
    <strong>ACADEMIA JURÍDICA</strong>
    <p>Plataforma de formación y estudio del Derecho.</p>
    <p>© <span id="currentYear"></span> RCO711111. Todos los derechos reservados.</p>
</footer>

<script>
const searchInput = document.getElementById("courseSearch");
const courseCards = document.querySelectorAll(".course-card");
const emptyMessage = document.getElementById("emptyMessage");

searchInput.addEventListener("input", function () {
    const searchTerm = this.value
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .trim();

    let visibleCourses = 0;

    courseCards.forEach(function (card) {
        const searchableText = (
            card.innerText + " " + card.dataset.search
        )
        .toLowerCase()
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "");

        const matches = searchableText.includes(searchTerm);

        card.style.display = matches ? "flex" : "none";

        if (matches) {
            visibleCourses++;
        }
    });

    emptyMessage.style.display =
        visibleCourses === 0 ? "block" : "none";
});

document.getElementById("currentYear").textContent =
    new Date().getFullYear();
</script>

</body>
</html>
