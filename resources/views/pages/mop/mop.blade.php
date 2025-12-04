@extends('layout')

@section('content')

<div id="mop-print-area">

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>MOP - Movimentação de Pessoal</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 30px;
            background: white;
            color: #000;
        }

        .page {
            width: 100%;
            padding: 20px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;   
            z-index: 2;
        }

        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: auto;
            opacity: 0.01;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 1;
        }

        @media print {
            .page::before {
                visibility: visible !important;
            }
        }

        .header-grid {
            display: grid;
            grid-template-columns: 40% 60%;
            border: 1px solid #bbb;
            margin-bottom: 20px;
        }

        .header-left {
            border-right: 1px solid #bbb;
            padding: 10px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .header-right div {
            border-bottom: 1px solid #ccc;
            padding: 6px;
            font-size: 12px;
            display: flex;
            justify-content: space-between;
        }

        h2.section-title {
            font-size: 13px;
            margin-top: 20px;
            font-weight: bold;
        }

        label {
            margin-bottom: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .box {
            border: 1px solid #aaa;
            padding: 10px;
            margin-top: 0px;
        }

        .row {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        input[type="text"], textarea {
            width: 100%;
            border: 1px solid #999;
            padding: 5px;
        }

        textarea {
            height: 50px;
        }

        .radio-group {
            margin-top: 8px;
        }

        footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #555;
        }

        .btns {
            height: 40px;
            margin-top: 50px;
            display: flex;
            gap: 20px;
        }

        button {
            padding: 10px 30px;
            background: #2d2d2d;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 13px;
        }

        button:hover {
            opacity: 0.8;
        }

        .logo {
            width: 200px;
            height: auto;
        }

        .error-msg {
            color: red;
            font-size: 12px;
            margin-top: 4px;
            display: block;
        }

        input.error, textarea.error {
            border-color: red !important;
        }

        .radio-error {
            outline: 1px solid red;
            padding: 5px;
        }

        .DrPaulo {
            margin-top: 20px;
            font-size: 10px;
        }

        .DrPaulo p  {
            font-size: 12px;
        }

        .signature-box {
            width: 100%;
            height: 55px;
            border: 1px solid #cfcfcf;
            margin-top: 5px;
            margin-bottom: 20px;
        }

        

        @media print {
            body * {
                visibility: hidden !important;
            }

            #mop-print-area, #mop-print-area * {
                visibility: visible !important;
            }

            #mop-print-area {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
            }

            .btns {
                display: none !important;
            }
        }
    </style>

</head>
<body>

<div class="page" id="page1">
    <img src="/logo.png" class="watermark">


    <div class="header-grid">
        <div class="header-left">
            <img src="/logo_belasartes.png" class="logo">
        </div>

        <div class="header-right">
            <div><span>Departamento</span><span>Recursos Humanos</span></div>
            <div><span>Versão</span><span>1.0</span></div>
            <div><span>Página</span><span>1 de 2</span></div>
            <div><span>Data</span><span class="current-date"></span></div>
        </div>
    </div>

    <h2 class="section-title">MOP - MOVIMENTAÇÃO DE PESSOAL - REPOSIÇÃO</h2>

    <h2 class="section-title">Dados do Solicitante</h2>
    <div class="box">
        <div class="row">
            <div style="width: 60%;">
                <label>Solicitante:</label>
                <input type="text" class="required">
                <small class="error-msg"></small>
            </div>

            <div style="width: 40%;">
                <label>Unidade:</label>
                <input type="text" class="required">
                <small class="error-msg"></small>
            </div>
        </div>

        <div class="row">
            <div style="width: 40%;">
                <label>Cargo:</label>
                <input type="text" class="required">
                <small class="error-msg"></small>
            </div>
            <div style="width: 40%;">
                <label>Departamento:</label>
                <input type="text" class="required">
                <small class="error-msg"></small>
            </div>

            <div style="width: 20%;">
                <label>Data:</label>
                <input type="text" class="required date-field data-input" maxlength="10" placeholder="DD/MM/AAAA">
                <small class="error-msg"></small>
            </div>
        </div>
    </div>

    <h2 class="section-title">Dados da Movimentação</h2>
    <div class="box">

        <div class="radio-group required-radio" data-name="tipo">
            <label><input type="radio" name="tipo"> Promoção</label>
            <label><input type="radio" name="tipo"> Transferência</label>
            <label><input type="radio" name="tipo"> Afastamento</label>
            <label><input type="radio" name="tipo"> Desligamento</label>
        </div>
        <small class="error-msg"></small>

        <div class="row">
            <div style="width: 45%;">
                <label>Cargo Atual:</label>
                <input type="text" class="required">
                <small class="error-msg"></small>
            </div>
            <div style="width: 45%;">
                <label>Cargo Proposto:</label>
                <input type="text" class="required">
                <small class="error-msg"></small>
            </div>
        </div>

        <div class="row">
            <div style="width: 45%;">
                <label>Salário Atual:</label>
                <input type="text" class="required">
                <small class="error-msg"></small>
            </div>
            <div style="width: 45%;">
                <label>Salário Proposto:</label>
                <input type="text" class="required">
                <small class="error-msg"></small>
            </div>
        </div>

    </div>

    <h2 class="section-title">Justificativa da Contratação</h2>
    <div class="box">
        <textarea class="required"></textarea>
        <small class="error-msg"></small>
    </div>

    <h2 class="section-title">Atribuições do Novo Cargo</h2>
    <div class="box">
        <textarea class="required"></textarea>
        <small class="error-msg"></small>
    </div>

    <h2 class="section-title">Requisitos e conhecimentos técnicos</h2>
    <div class="box">
        <textarea class="required"></textarea>
        <small class="error-msg"></small>
    </div>

</div>

<div class="page" id="page2">
    <img src="/logo.png" class="watermark">


    <div class="header-grid">
        <div class="header-left">
            <img src="/logo_belasartes.png" class="logo">
        </div>

        <div class="header-right">
            <div><span>Departamento</span><span>Recursos Humanos</span></div>
            <div><span>Versão</span><span>1.0</span></div>
            <div><span>Página</span><span>2 de 2</span></div>
            <div><span>Data</span><span class="current-date"></span></div>
        </div>
    </div>

    <h2 class="section-title">Assinaturas</h2>
    <div class="box">
        <label>Movimentação prevê orçamento?</label>

        <div class="radio-group required-radio" data-name="orcamento">
            <label><input type="radio" name="orcamento"> Sim</label>
            <label><input type="radio" name="orcamento"> Não</label>
        </div>
        <small class="error-msg"></small>

        <div class="row">
            <div style="width: 50%;">
                <label>Gestor:</label>
                <input type="text" class="required">
                <small class="error-msg"></small>
            </div>

            <div style="width: 50%;">
                <label>Diretor da Área:</label>
                <input type="text" class="required">
                <small class="error-msg"></small>
            </div>
        </div>
    </div>

    <h2 class="section-title">Para uso do RH</h2>
    <div class="box">
        <textarea></textarea>
    </div>

    <h2 class="section-title">Presidência – Reitoria</h2>
    <div class="box">
        <label>Despacho Final:</label>
        <div class="radio-group required-radio" data-name="despacho">
            <label><input type="radio" name="despacho"> Deferido</label>
            <label><input type="radio" name="despacho"> Indeferido</label>
        </div>
        <small class="error-msg"></small>

        <div class="DrPaulo">
            <p>Assinatura</p>
            <div class="signature-box"></div>
            <p>Prof. Dr. Paulo Antônio Gomes Cardim</p>
            <p>Data: ____ / ____ / ______</p>
        </div>
    </div>

</div>

<div class="btns">
    <button onclick="if(validarFormulario()) window.print()">🖨 Imprimir</button>
    <button onclick="if(validarFormulario()) baixarPDF()">⬇ Baixar PDF</button>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>

    document.querySelectorAll(".data-input").forEach(input => {
        input.addEventListener("input", function () {
            let v = this.value.replace(/\D/g, "");
            if (v.length > 8) v = v.substring(0, 8);

            if (v.length >= 5) {
                this.value = v.replace(/(\d{2})(\d{2})(\d{0,4})/, "$1/$2/$3");
            } else if (v.length >= 3) {
                this.value = v.replace(/(\d{2})(\d{0,2})/, "$1/$2");
            } else {
                this.value = v;
            }
        });
    });


    function validarFormulario() {
        let valido = true;

        document.querySelectorAll(".error-msg").forEach(e => e.textContent = "");
        document.querySelectorAll(".error").forEach(e => e.classList.remove("error"));
        document.querySelectorAll(".radio-error").forEach(e => e.classList.remove("radio-error"));

        document.querySelectorAll(".required").forEach(field => {
            if (field.value.trim() === "") {
                field.classList.add("error");
                field.nextElementSibling.textContent = "Campo obrigatório.";
                valido = false;
            }
        });

        document.querySelectorAll(".required-radio").forEach(group => {
            let name = group.getAttribute("data-name");
            let checked = document.querySelector(`input[name='${name}']:checked`);

            if (!checked) {
                group.classList.add("radio-error");
                group.nextElementSibling.textContent = "Selecione uma opção.";
                valido = false;
            }
        });

        const dataField = document.querySelector(".date-field");
        const regexData = /^\d{2}\/\d{2}\/\d{4}$/;

        if (!regexData.test(dataField.value.trim())) {
            dataField.classList.add("error");
            dataField.nextElementSibling.textContent = "Data inválida (DD/MM/AAAA).";
            valido = false;
        }

        return valido;
    }


    async function baixarPDF() {
        const { jsPDF } = window.jspdf;

        const pdf = new jsPDF('p', 'mm', 'a4');

        const pages = ["page1", "page2"];

        for (let i = 0; i < pages.length; i++) {

            const div = document.getElementById(pages[i]);

            const canvas = await html2canvas(div, { scale: 2 });

            const imgData = canvas.toDataURL("image/png");
            const imgProps = pdf.getImageProperties(imgData);

            const pdfWidth = pdf.internal.pageSize.getWidth();
            const pdfHeight = (imgProps.height * pdfWidth) / imgProps.width;

            pdf.addImage(imgData, "PNG", 0, 0, pdfWidth, pdfHeight);

            if (i < pages.length - 1) pdf.addPage();
        }

        pdf.save("MOP.pdf");

    }

    document.querySelectorAll('.current-date').forEach(span => {
        const today = new Date();
        span.textContent = today.toLocaleDateString('pt-BR');
    });

    

</script>


</body>
</html>

</div>

@endsection
