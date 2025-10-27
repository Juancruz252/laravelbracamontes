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
        /* Estilo para la tarjeta de preguntas */
        .pregunta-container {
            transition: all 0.5s ease;
        }

        /* Estilos para los select deshabilitados */
        .form-select:disabled {
            background-color: #f0f0f0;
            color: #888;
        }

        /* Estilos de botones */
        .btn-primary {
            background-color: #007bff;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        /* Espaciado y estructura general */
        body {
            font-family: Arial, sans-serif;
            background-color: #f7f9fc;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin-top: 5rem;
        }

        .card {
            border-radius: 10px;
            padding: 30px;
        }

        h4 {
            color: #007bff;
        }

        .form-label {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Configurar Preguntas Secretas -->
    <div class="container">
        <div class="card shadow-lg p-4">
            <h4 class="mb-3 text-center">Configurar Preguntas Secretas</h4>

            <form action="/preguntas_secretas" method="POST" id="preguntasForm">
                @csrf
                <input type="hidden" name="cod_usuario" id="cod_usuario" value="{{ session('cod_usuario') }}">

                @for ($i = 1; $i <= 3; $i++)
                    <div class="pregunta-container mb-4" id="pregunta{{ $i }}Container" style="{{ $i > 1 ? 'display: none;' : '' }}; transition: all 0.5s ease;">
                        <label for="pregunta{{ $i }}" class="form-label">Pregunta secreta {{ $i }}</label>
                        <select class="form-select pregunta-select" name="cod_pregunta{{ $i }}" id="pregunta{{ $i }}" required>
                            <option value="" selected disabled>Selecciona una pregunta</option>
                            @foreach ($preguntas as $pregunta)
                                <option value="{{ $pregunta['COD_PREGUNTA'] }}">{{ $pregunta['PREGUNTA'] }}</option>
                            @endforeach
                        </select>

                        <label for="respuesta{{ $i }}" class="form-label mt-2">Respuesta:</label>
                        <input type="text" class="form-control" id="respuesta{{ $i }}" name="respuesta{{ $i }}" required>
                    </div>
                @endfor

                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-primary" id="btnSiguiente">Siguiente</button>
                    <button type="submit" class="btn btn-success" id="btnAceptar" style="display: none;">Aceptar</button>
                </div>
            </form>
        </div>
    </div>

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
