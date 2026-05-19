@extends('layouts.app')

@php
    $hide_sidebar = true;
@endphp

@section('titulo_pagina', 'Expedientes')

@section('contenido')
<div class="row justify-content-center mt-5">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between bg-primary">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fas fa-search mr-2"></i> Buscar Expediente
                </h6>
            </div>
            <div class="card-body text-center">
                <p class="text-muted mb-4">Busca por nombre de dueño, nombre de mascota o folio (ID de mascota)</p>
                
                <div class="form-group position-relative">
                    <div class="input-group input-group-lg mb-3">
                        <input type="text" id="buscador-expedientes" class="form-control" placeholder="Escribe para buscar..." aria-label="Buscador" aria-describedby="button-addon2">
                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button" id="button-addon2">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    
                    {{-- Contenedor de resultados de búsqueda en vivo --}}
                    <div id="resultados-busqueda" class="list-group position-absolute w-100 shadow text-left" style="z-index: 1000; display: none; max-height: 300px; overflow-y: auto;">
                        <!-- Resultados insertados por JS -->
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-outline-primary btn-lg mx-2 my-1" id="btn-ver-consultas" disabled>
                        <i class="fas fa-notes-medical mr-1"></i> Ver Consultas
                    </button>
                    <a href="#" class="btn btn-success btn-lg mx-2 my-1">
                        <i class="fas fa-plus mr-1"></i> Nuevo Paciente/Mascota
                    </a>
                </div>
                
                {{-- Contenedor para mostrar la info de la mascota seleccionada --}}
                <div id="mascota-seleccionada" class="mt-4 alert alert-info text-left d-none">
                    <h5>Mascota Seleccionada:</h5>
                    <p class="mb-1"><strong>Nombre:</strong> <span id="sel-nombre"></span></p>
                    <p class="mb-1"><strong>Dueño:</strong> <span id="sel-dueno"></span></p>
                    <p class="mb-0"><strong>Folio:</strong> <span id="sel-folio"></span></p>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputBuscador = document.getElementById('buscador-expedientes');
        const contenedorResultados = document.getElementById('resultados-busqueda');
        const btnVerConsultas = document.getElementById('btn-ver-consultas');
        const panelSeleccionada = document.getElementById('mascota-seleccionada');
        
        let mascotaIdSeleccionada = null;

        inputBuscador.addEventListener('input', function() {
            let query = this.value.trim();
            
            if (query.length < 2) {
                contenedorResultados.style.display = 'none';
                return;
            }

            let url = "{{ route('admin.expedientes.buscar') }}?q=" + encodeURIComponent(query);
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    contenedorResultados.innerHTML = '';
                    
                    if (data.length === 0) {
                        contenedorResultados.innerHTML = '<div class="list-group-item text-muted">No se encontraron resultados</div>';
                    } else {
                        data.forEach(item => {
                            let btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = 'list-group-item list-group-item-action';
                            btn.innerHTML = `
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1"><i class="fas fa-paw text-primary mr-1"></i> ${item.nombre}</h6>
                                    <small class="text-muted">Folio: ${item.id}</small>
                                </div>
                                <p class="mb-1 small">Dueño: ${item.dueno_nombre} ${item.dueno_apellidos}</p>
                            `;
                            btn.addEventListener('click', function() {
                                // Seleccionar mascota
                                inputBuscador.value = `${item.nombre} (Dueño: ${item.dueno_nombre})`;
                                contenedorResultados.style.display = 'none';
                                
                                // Mostrar panel
                                panelSeleccionada.classList.remove('d-none');
                                document.getElementById('sel-nombre').textContent = item.nombre;
                                document.getElementById('sel-dueno').textContent = `${item.dueno_nombre} ${item.dueno_apellidos}`;
                                document.getElementById('sel-folio').textContent = item.id;
                                
                                // Habilitar botón de ver consultas
                                btnVerConsultas.disabled = false;
                                btnVerConsultas.onclick = () => window.location.href = `/expedientes/${item.id}/consultas`;
                            });
                            contenedorResultados.appendChild(btn);
                        });
                    }
                    contenedorResultados.style.display = 'block';
                })
                .catch(error => console.error('Error buscando:', error));
        });

        // Ocultar resultados si se hace click fuera
        document.addEventListener('click', function(e) {
            if (!inputBuscador.contains(e.target) && !contenedorResultados.contains(e.target)) {
                contenedorResultados.style.display = 'none';
            }
        });
    });
</script>
@endpush
