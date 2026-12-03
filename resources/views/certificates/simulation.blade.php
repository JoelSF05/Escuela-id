<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        @page {
            size: A4 landscape;
            margin: 5mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            color: #18324a;
            font-family: "DejaVu Sans", sans-serif;
        }

        .certificate {
            position: relative;
            width: 282mm;
            height: 190mm;
            margin: 0 auto;
            border: 2mm solid #0e3b66;
            background: #f4f9fc;
            text-align: center;
        }

        .certificate-inner-frame {
            position: absolute;
            z-index: 5;
            top: 3mm;
            right: 3mm;
            bottom: 3mm;
            left: 3mm;
            border: .5mm solid #91c6e8;
        }

        .certificate-top-bar {
            position: absolute;
            z-index: 2;
            top: 0;
            right: 0;
            left: 0;
            height: 4mm;
            border-bottom: 1mm solid #1b6ca8;
            background: #0e3b66;
        }

        .certificate-top-accent {
            position: absolute;
            z-index: 3;
            top: 4mm;
            left: 43mm;
            width: 42mm;
            height: 1mm;
            background: #91c6e8;
        }

        .certificate-background-pattern {
            position: absolute;
            z-index: 0;
            top: 0;
            left: 43mm;
            width: 235mm;
            height: 186mm;
        }

        .certificate-corner {
            position: absolute;
            z-index: 4;
            width: 9mm;
            height: 9mm;
            border-color: #1b6ca8;
            border-style: solid;
        }

        .certificate-corner-top-left {
            top: 9mm;
            left: 48mm;
            border-width: .8mm 0 0 .8mm;
        }

        .certificate-corner-top-right {
            top: 9mm;
            right: 9mm;
            border-width: .8mm .8mm 0 0;
        }

        .certificate-corner-bottom-left {
            bottom: 9mm;
            left: 48mm;
            border-width: 0 0 .8mm .8mm;
        }

        .certificate-corner-bottom-right {
            right: 9mm;
            bottom: 9mm;
            border-width: 0 .8mm .8mm 0;
        }

        .certificate-sidebar {
            position: absolute;
            z-index: 1;
            top: 0;
            bottom: 0;
            left: 0;
            width: 43mm;
            background: #0e3b66;
            color: #fff;
            text-align: center;
        }

        .sidebar-content {
            position: absolute;
            z-index: 1;
            top: 14mm;
            right: 4mm;
            left: 4mm;
        }

        .sidebar-pattern {
            position: absolute;
            z-index: 0;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .sidebar-emblem {
            position: relative;
            width: 27mm;
            height: 27mm;
            margin: 0 auto;
            border: 1px solid #91c6e8;
            border-radius: 50%;
            background: #1b6ca8;
        }

        .sidebar-logo {
            position: absolute;
            top: 4mm;
            left: 4.1mm;
            width: 19mm;
            height: 19mm;
        }

        .sidebar-school {
            margin: 3mm 0 0;
            color: #fff;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1px;
            line-height: 1.6;
        }

        .sidebar-divider {
            width: 17mm;
            margin: 8mm auto;
            border-top: 1px solid #91c6e8;
        }

        .sidebar-kicker {
            margin: 0 0 3mm;
            color: #91c6e8;
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 1px;
            line-height: 1.5;
        }

        .sidebar-motto {
            margin: 0;
            color: #fff;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: .3px;
            line-height: 1.55;
        }

        .sidebar-values {
            position: absolute;
            z-index: 1;
            right: 4mm;
            bottom: 13mm;
            left: 4mm;
            margin: 0;
            color: #91c6e8;
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 1px;
            line-height: 1.8;
        }

        .watermark {
            position: absolute;
            z-index: 4;
            top: 8mm;
            right: 8mm;
            padding: 2mm 3mm;
            border: 1px solid #91c6e8;
            border-left: 1.5mm solid #1b6ca8;
            border-radius: 5mm;
            color: #0e3b66;
            background: #f2f8fc;
            font-size: 7px;
            font-weight: bold;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .certificate-content {
            position: absolute;
            z-index: 3;
            top: 24mm;
            right: 18mm;
            left: 62mm;
        }

        .certificate-kicker {
            display: inline-block;
            margin: 0 0 1mm;
            padding: 1.2mm 4mm;
            border: .4mm solid #b9d9ed;
            border-radius: 6mm;
            color: #286ea3;
            background: #f2f8fc;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 1.4px;
        }

        h1 {
            margin: 0;
            color: #0e3b66;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 30px;
            font-weight: bold;
            letter-spacing: -1px;
        }

        .heading-ornament {
            width: 46mm;
            height: 2mm;
            margin: 1mm auto 2mm;
            font-size: 0;
            text-align: center;
        }

        .heading-ornament span {
            display: inline-block;
            width: 19mm;
            margin: 0 1mm;
            border-top: .5mm solid #91c6e8;
            vertical-align: middle;
        }

        .heading-ornament i {
            display: inline-block;
            width: 1.5mm;
            height: 1.5mm;
            border: .4mm solid #1b6ca8;
            border-radius: 50%;
            background: #fff;
            vertical-align: middle;
        }

        .certificate-type {
            margin: 0 0 5mm;
            color: #286ea3;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .certificate-type span {
            display: inline-block;
            width: 12mm;
            margin: 0 2mm;
            border-top: 1px solid #91c6e8;
            vertical-align: middle;
        }

        .intro {
            margin: 0 0 4mm;
            font-size: 13px;
        }

        .recipient {
            margin: 0;
            color: #0e3b66;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: -.5px;
            line-height: 1.25;
        }

        .recipient-panel {
            display: table;
            width: 175mm;
            height: 23mm;
            margin: 0 auto 5mm;
            padding: 0 7mm;
            border-radius: 2mm;
            border: 1px solid #b9d9ed;
            border-left: 2mm solid #1b6ca8;
            background: #f7fbfe;
        }

        .recipient-panel-content {
            display: table-cell;
            vertical-align: middle;
        }

        .recipient-label {
            margin: 0 0 1mm;
            color: #5284a5;
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 1.5px;
        }

        .reason-label {
            margin: 0 0 2mm;
            color: #286ea3;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .reason {
            max-width: 170mm;
            margin: 0 auto 5mm;
            color: #17334a;
            font-size: 12px;
            line-height: 1.55;
        }

        .course-block {
            width: 155mm;
            margin: 0 auto 4mm;
            padding: 3mm 5mm;
            border-radius: 2mm;
            border-top: 1px solid #91c6e8;
            border-right: 1px solid #91c6e8;
            border-bottom: 1px solid #91c6e8;
            border-left: 2mm solid #1b6ca8;
            background: #eaf4fa;
        }

        .course-label {
            margin: 0 0 1mm;
            color: #286ea3;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 1.5px;
        }

        .course {
            margin: 0;
            color: #0e3b66;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 12px;
            font-weight: bold;
        }

        .course-category {
            margin: 1mm 0 0;
            color: #667481;
            font-size: 9px;
        }

        .date {
            display: inline-block;
            margin: 0;
            padding: 1.5mm 4mm;
            border: .3mm solid #d5e8f4;
            border-radius: 5mm;
            color: #286ea3;
            background: #f7fbfe;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 10px;
        }

        .signature {
            width: 55mm;
            margin: 12mm auto 0;
            padding-top: 2mm;
            border-top: 1px solid #286ea3;
        }

        .signature strong,
        .signature span {
            display: block;
        }

        .signature strong {
            color: #0e3b66;
            font-family: "DejaVu Sans", sans-serif;
            font-size: 11px;
        }

        .signature span {
            margin-top: 1mm;
            color: #5d7385;
            font-size: 9px;
        }

        .certificate-footer {
            position: absolute;
            right: 18mm;
            bottom: 9mm;
            left: 62mm;
            padding-top: 2mm;
            border-top: 1px solid #91c6e8;
            color: #286ea3;
            font-size: 7px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <main class="certificate">
        <div class="certificate-inner-frame"></div>
        <img class="certificate-background-pattern" src="{{ $pattern }}" alt="">
        <div class="certificate-top-bar"></div>
        <div class="certificate-top-accent"></div>
        <aside class="certificate-sidebar">
            <img class="sidebar-pattern" src="{{ $sidebarPattern }}" alt="">
            <div class="sidebar-content">
                <div class="sidebar-emblem">
                    <img class="sidebar-logo" src="{{ $logo }}" alt="">
                </div>
                <p class="sidebar-school">ESCUELA DE<br>LIDERAZGO</p>
                <div class="sidebar-divider"></div>
                <p class="sidebar-kicker">ESCUELA DE FORMACIÓN CIUDADANA</p>
                <p class="sidebar-motto">Aprender<br>para<br>transformar</p>
            </div>
            <p class="sidebar-values">CIUDADANÍA<br>INTEGRIDAD<br>DEMOCRACIA</p>
        </aside>
        <div class="certificate-corner certificate-corner-top-left"></div>
        <div class="certificate-corner certificate-corner-top-right"></div>
        <div class="certificate-corner certificate-corner-bottom-left"></div>
        <div class="certificate-corner certificate-corner-bottom-right"></div>
        <div class="watermark">SIMULACIÓN · SIN VALIDEZ OFICIAL</div>
        <div class="certificate-content">
            <p class="certificate-kicker">RECONOCIMIENTO ACADÉMICO</p>
            <h1>Certificado</h1>
            <div class="heading-ornament"><span></span><i></i><span></span></div>
            <p class="certificate-type"><span></span>DE PARTICIPACIÓN<span></span></p>
            <p class="intro">La Escuela de Liderazgo otorga el presente certificado a</p>
            <div class="recipient-panel">
                <div class="recipient-panel-content">
                    <p class="recipient-label">PARTICIPANTE</p>
                    <p class="recipient">{{ $recipient }}</p>
                </div>
            </div>
            <p class="reason-label">En reconocimiento a</p>
            <p class="reason">{{ $reason }}</p>
            <div class="course-block">
                <p class="course-label">PROGRAMA DE FORMACIÓN</p>
                <p class="course">{{ $course['title'] }}</p>
                <p class="course-category">{{ $course['category'] }}</p>
            </div>
            <p class="date">Lima, Perú · {{ $date }}</p>
            <div class="signature">
                <strong>Escuela de Liderazgo</strong>
                <span>Institución otorgante</span>
            </div>
        </div>
        <div class="certificate-footer">APRENDER PARA TRANSFORMAR · ESCUELA DE LIDERAZGO</div>
    </main>
</body>
</html>
