<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Recursos Productos</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body{
    background:#1f1f1f;
    padding:10px;
}

/* TEXTO SUPERIOR */

.titulo-page{
    color:#8d8d8d;
    font-size:20px;
    margin-bottom:10px;
}

/* CONTENEDOR AZUL */

.contenedor{
    background:#18d2e3;
    border-radius:25px;
    padding:18px;
}

/* CARD BLANCA */

.card{
    background:#f5f5f5;
    border-radius:15px;
    padding:30px 35px;
}

/* TITULO */

.titulo{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:25px;
}

.titulo img{
    width:45px;
}

.titulo h2{
    font-size:34px;
    color:#111;
}

/* ALERTA */

.info{
    background:#fff2b6;
    padding:16px;
    border-radius:8px;
    margin-bottom:40px;
    font-size:17px;
    font-weight:bold;
    color:#222;
}

/* FORMULARIO */

.form{
    width:100%;
}

.fila{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:30px 0;
    border-bottom:1px solid #d7d7d7;
}

.fila label{
    font-size:22px;
    font-weight:bold;
    color:#222;
}

.input-box{
    position:relative;
}

.input-box span{
    position:absolute;
    left:15px;
    top:50%;
    transform:translateY(-50%);
    font-size:22px;
    color:#444;
}

.input-box input{
    width:285px;
    height:42px;
    border:1px solid #cfcfcf;
    border-radius:8px;
    padding-left:35px;
    font-size:18px;
    background:white;
    outline:none;
}

/* BOTONES */

.botones{
    display:flex;
    justify-content:center;
    gap:30px;
    margin-top:35px;
}

.btn{
    background:#ffb300;
    color:white;
    text-decoration:none;
    padding:14px 35px;
    border-radius:8px;
    font-size:18px;
    font-weight:bold;
    transition:.3s;
}

.btn:hover{
    transform:scale(1.05);
}

</style>
</head>

<body>

<h3 class="titulo-page">Recursos</h3>

<div class="contenedor">

    <div class="card">

        <!-- TITULO -->
        <div class="titulo">

            <img src="https://cdn-icons-png.flaticon.com/512/2331/2331941.png">

            <h2>Recursos Productos</h2>

        </div>

        <!-- ALERTA -->
        <div class="info">
            💡 Estos datos son la clave de la salud financiera y sostenibilidad del negocio.
        </div>

        <!-- FORM -->
        <div class="form">

            <div class="fila">

                <label>Monto inicial</label>

                <div class="input-box">
                    <span>$</span>
                    <input type="number">
                </div>

            </div>

            <div class="fila">

                <label>Costos fijos</label>

                <div class="input-box">
                    <span>$</span>
                    <input type="number">
                </div>

            </div>

        </div>

        <!-- BOTONES -->
        <div class="botones">

            <a href="{{ url('/materiales') }}" class="btn">
                ⬅ Anterior
            </a>

            <a href="{{ url('/calculos') }}" class="btn">
                Siguiente ➡
            </a>

        </div>

    </div>

</div>

</body>
</html>