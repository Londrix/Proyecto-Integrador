<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recursos Servicio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background: linear-gradient(90deg, #1c1c1f, #111111);
            font-family: 'Segoe UI', sans-serif;
        }

        .card-custom{
            background: #f4f4f4;
            border: 12px solid #18d7e6;
            border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,.4);
        }

        .title-main{
            font-weight: 800;
            font-size: 2.3rem;
            color: #000;
        }

        .alert-custom{
            background: #ffe9a8;
            border-radius: 12px;
            padding: 15px;
            font-weight: 500;
            color: #5a4a00;
        }

        .form-control{
            height: 45px;
            border-radius: 10px;
        }

        .input-group-text{
            background: white;
            border-radius: 10px 0 0 10px;
        }

        .row-item{
            border-bottom: 1px solid #ddd;
            padding: 25px 0;
        }

        .icon{
            font-size: 28px;
            width: 60px;
            height: 60px;
            display:flex;
            align-items:center;
            justify-content:center;
            background: #e7f7f8;
            border-radius: 15px;
        }

        .btn-custom{
            background: #ffb800;
            border: none;
            padding: 12px 35px;
            border-radius: 10px;
            font-weight: 700;
            color: white;
            transition: .3s;
        }

        .btn-custom:hover{
            background: #e0a300;
            transform: scale(1.05);
        }

    </style>

</head>

<body>

<div class="container py-4">

    <div class="card-custom p-4">

        <!-- TITULO -->
        <div class="d-flex align-items-center gap-3 mb-3">

            <div class="icon">
                💼
            </div>

            <h1 class="title-main">
                Recursos Servicio
            </h1>

        </div>

        <!-- MENSAJE -->
        <div class="alert-custom mb-4">
            💡 Registra los recursos necesarios para brindar tu servicio de manera sostenible.
        </div>

        <!-- MONTO INICIAL -->
        <div class="row row-item align-items-center">

            <div class="col-md-6 d-flex align-items-center gap-3">

                <div class="icon">💲</div>

                <div>
                    <h5 class="fw-bold">Monto inicial</h5>
                    <small>Capital inicial para comenzar</small>
                </div>

            </div>

            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" placeholder="0.00">
                </div>
            </div>

        </div>

        <!-- FLUJO MENSUAL -->
        <div class="row row-item align-items-center">

            <div class="col-md-6 d-flex align-items-center gap-3">

                <div class="icon">📈</div>

                <div>
                    <h5 class="fw-bold">Flujo mensual estimado</h5>
                    <small>Ingreso aproximado mensual</small>
                </div>

            </div>

            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" placeholder="0.00">
                </div>
            </div>

        </div>

        <!-- COSTOS FIJOS -->
        <div class="row row-item align-items-center">

            <div class="col-md-6 d-flex align-items-center gap-3">

                <div class="icon">🧾</div>

                <div>
                    <h5 class="fw-bold">Costos fijos</h5>
                    <small>Gastos mensuales constantes</small>
                </div>

            </div>

            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" placeholder="0.00">
                </div>
            </div>

        </div>

        <!-- MATERIALES -->
        <div class="row row-item align-items-center">

            <div class="col-md-6 d-flex align-items-center gap-3">

                <div class="icon">❓</div>

                <div>
                    <h5 class="fw-bold">¿Requiere materiales?</h5>
                </div>

            </div>

            <div class="col-md-6 d-flex gap-4">

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="materiales">
                    <label class="form-check-label">Sí requiere</label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="materiales">
                    <label class="form-check-label">No requiere</label>
                </div>

            </div>

        </div>

        <!-- BOTONES -->
        <div class="d-flex justify-content-center gap-4 mt-4">

            <button class="btn-custom">
                ⬅ Anterior
            </button>

            <button class="btn-custom">
                Siguiente ➡
            </button>

        </div>

    </div>

</div>

</body>
</html>