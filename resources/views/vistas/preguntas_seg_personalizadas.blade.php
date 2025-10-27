<!DOCTYPE html>

<script>
/**
 * Copyright (c) 2025 UNIVERSIDAD NACIONAL AUTONOMA DE HONDURAS. Todos los derechos reservados.
 * Este código forma parte del sistema SUBLIMAX y está protegido por las leyes de copyright.
 * Grupo: Data Squat
 * Clase de Analisis y Diseño de sistemas = Lic. Claudia Nuñez
 * Clase de Programacion e Implementacion de sistemas= Lic. Karla Garcia
 * 
 * Grupo: Squat Data:
 *       * Roció Mercedes Reyes chirino       20211021578
 *       * Vihanca Nayelly Bordas Bernárdez   20211022134
 *       * Levic Moises Borjas Velasquez      20191001330
 *       * Dulce Michelle Garcia Mancia       20211021706
 *       * Juan José Cruz Osorio              20181000763
 *       * Eduardo David Rivera Matamoros     20211001792
 *       * Cristian David Pineda Pavon        20191002180
 */
</script>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurar Preguntas Secretas</title>
    <!-- Importar Bootstrap desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f1f4f8;
            font-family: 'Playfair Display', serif;
            margin: 0;
            padding: 0;
        }

        .form-container {
            width: 400px;
            margin: 80px auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .form-header {
            background-color: #0d6efd;
            padding: 15px;
            text-align: center;
            color: white;
            font-size: 18px;
            font-weight: bold;
        }

        .formulario-paso {
            display: none;
            padding: 25px;
        }

        label {
            font-weight: bold;
            color: #333;
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .btn-container {
            text-align: center;
        }

        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 0 5px;
            cursor: pointer;
        }

        .btn-azul {
            background-color: #007bff;
            color: white;
        }

        .btn-gris {
            background-color: #6c757d;
            color: white;
        }

        .btn-verde {
            background-color: #28a745;
            color: white;
        }

        .btn-rojo {
            background-color: #dc3545;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Configurar Preguntas Secretas -->
@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow p-4">
        <h4 class="text-center text-primary mb-4">Configurar Preguntas Secretas</h4>

        <form action="{{ route('preguntas.actualizar') }}" method="POST" id="formulario-preguntas">
            @csrf
            <input type="hidden" name="cod_usuario" value="{{ session('cod_usuario') }}">

            {{-- Paso 1 --}}
            <div class="paso" id="paso-1">
                <h5 class="text-secondary mb-3">Pregunta secreta 1</h5>
                <div class="mb-3">
                    <label>Escriba una pregunta:</label>
                    <input type="text" name="pregunta1" placeholder="Ej: ¿Nombre de tu primera mascota?" required>
                </div>
                <div class="mb-3">
                    <label>Escriba su respuesta:</label>
                    <input type="text" name="respuesta1" placeholder="Ej: Firulais" required>
                </div>
                <button type="button" class="btn btn-primary" onclick="mostrarPaso(2)">Siguiente</button>
            </div>

            {{-- Paso 2 --}}
            <div class="paso d-none" id="paso-2">
                <h5 class="text-secondary mb-3">Pregunta secreta 2</h5>
                <div class="mb-3">
                    <label>Escriba una pregunta:</label>
                    <input type="text" name="pregunta2" placeholder="Ej: ¿Nombre de tu mejor amigo de infancia?" required>
                </div>
                <div class="mb-3">
                    <label>Escriba su respuesta:</label>
                    <input type="text" name="respuesta2" placeholder="Ej: Carlos" required>
                </div>
                <button type="button" class="btn btn-primary" onclick="mostrarPaso(3)">Siguiente</button>
            </div>

            {{-- Paso 3 --}}
            <div class="paso d-none" id="paso-3">
                <h5 class="text-secondary mb-3">Pregunta secreta 3</h5>
                <div class="mb-3">
                    <label>Escriba una pregunta:</label>
                    <input type="text" name="pregunta3" placeholder="Ej: ¿Ciudad donde naciste?" required>
                </div>
                <div class="mb-3">
                    <label>Escriba su respuesta:</label>
                     <input type="text" name="respuesta3" placeholder="Ej: Tegucigalpa" required>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-success">Guardar preguntas</button>
                    <a href="{{ route('perfil.index') }}" class="btn btn-secondary ms-2">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Script para cambiar pasos con validación --}}
<script>
    function mostrarPaso(paso) {
        const camposPasoAnterior = document.querySelectorAll('#paso-' + (paso - 1) + ' input');

        for (let campo of camposPasoAnterior) {
            if (campo.value.trim() === '') {
                alert('Debe rellenar todos los campos antes de continuar.');
                return;
            }
        }

        const pasos = document.querySelectorAll('.paso');
        pasos.forEach(p => p.classList.add('d-none'));

        const pasoActual = document.getElementById('paso-' + paso);
        if (pasoActual) {
            pasoActual.classList.remove('d-none');
        }
    }
</script>
@endsection

    <!-- Sección para los Scripts de Bootstrap y Funcionalidad -->
    <section>
      <!-- Scripts de Bootstrap y Funcionalidad -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
      <script>
          document.addEventListener("DOMContentLoaded", function () {
              let preguntaActual = 1;
              const totalPreguntas = 3;
              const preguntasSeleccionadas = new Set();
              const selects = document.querySelectorAll(".pregunta-select");

              // Función para actualizar las opciones de los select
              function actualizarOpciones() {
                  selects.forEach(select => {
                      Array.from(select.options).forEach(option => {
                          if (option.value && preguntasSeleccionadas.has(option.value) && option.value !== select.value) {
                              option.disabled = true;
                          } else {
                              option.disabled = false;
                          }
                      });
                  });
              }

              // Al presionar "Siguiente", avanzamos al siguiente conjunto de preguntas
              document.getElementById("btnSiguiente").addEventListener("click", function () {
                  const selectActual = document.getElementById(`pregunta${preguntaActual}`);
                  const respuestaActual = document.getElementById(`respuesta${preguntaActual}`);

                  // Validamos que se haya seleccionado una pregunta y escrita una respuesta
                  if (selectActual.value && respuestaActual.value.trim()) {
                      preguntasSeleccionadas.add(selectActual.value);
                      actualizarOpciones();

                      // Ocultar la pregunta actual y mostrar la siguiente
                      if (preguntaActual < totalPreguntas) {
                          document.getElementById(`pregunta${preguntaActual}Container`).style.display = "none";
                          preguntaActual++;
                          document.getElementById(`pregunta${preguntaActual}Container`).style.display = "block";
                      }

                      // Mostrar el botón "Aceptar" cuando todas las preguntas sean completadas
                      if (preguntaActual === totalPreguntas) {
                          document.getElementById("btnSiguiente").style.display = "none";
                          document.getElementById("btnAceptar").style.display = "block";
                      }
                  } else {
                      alert("Debes seleccionar una pregunta y proporcionar una respuesta.");
                  }
              });
          });
      </script>
  </section>
</body>
</html>