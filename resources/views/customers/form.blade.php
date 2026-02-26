@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>{{ isset($id) ? 'Editar Cliente' : 'Nuevo Cliente' }}</h2>
    </div>
    <div class="card-body">
        <form id="customerForm">
            <div class="mb-3">
                <label for="fullName" class="form-label">Nombre completo</label>
                <input type="text" class="form-control" id="fullName" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Teléfono</label>
                <input type="text" class="form-control" id="phone">
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="isActive" checked>
                <label class="form-check-label" for="isActive">Activo</label>
            </div>
            <button type="submit" class="btn btn-success">Guardar</button>
            <a href="{{ route('customers.list') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('customerForm');
        const urlParams = new URLSearchParams(window.location.search);
        const id = {{ $id ?? 'null' }};

        if (id) {
            axios.get(`/api/customers/${id}`)
                .then(response => {
                    document.getElementById('fullName').value = response.data.fullName;
                    document.getElementById('email').value = response.data.email;
                    document.getElementById('phone').value = response.data.phone || '';
                    document.getElementById('isActive').checked = response.data.isActive;
                })
                .catch(error => console.error(error));
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const data = {
                fullName: document.getElementById('fullName').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value || null,
                isActive: document.getElementById('isActive').checked
            };

            const request = id
                ? axios.put(`/api/customers/${id}`, data)
                : axios.post('/api/customers', data);

            request
                .then(() => window.location.href = '{{ route("customers.list") }}')
                .catch(error => {
                    if (error.response && error.response.status === 422) {
                        alert('Error de validación: ' + JSON.stringify(error.response.data.errors));
                    } else {
                        alert('Error al guardar');
                    }
                });
        });
    });
</script>
@endpush