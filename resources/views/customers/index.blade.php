
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Clientes</h1>
    <a href="{{ route('customers.create') }}" class="btn btn-primary">Nuevo Cliente</a>
</div>

<div class="mb-3">
    <input type="text" id="search" class="form-control" placeholder="Buscar por nombre o email...">
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Activo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody id="customers-table">
    </tbody>
</table>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadCustomers();

        document.getElementById('search').addEventListener('keyup', function() {
            loadCustomers(this.value);
        });
    });

    function loadCustomers(search = '') {
        axios.get('/api/customers', { params: { search } })
            .then(response => {
                const tbody = document.getElementById('customers-table');
                tbody.innerHTML = '';
                response.data.forEach(customer => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${customer.id}</td>
                        <td>${customer.fullName}</td>
                        <td>${customer.email}</td>
                        <td>${customer.phone || '-'}</td>
                        <td>${customer.isActive ? 'Sí' : 'No'}</td>
                        <td>
                            <a href="/customers/${customer.id}/edit" class="btn btn-sm btn-warning">Editar</a>
                            <button class="btn btn-sm btn-danger" onclick="deleteCustomer(${customer.id})">Eliminar</button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            })
            .catch(error => console.error(error));
    }

    function deleteCustomer(id) {
        if (confirm('¿Estás seguro de eliminar este cliente?')) {
            axios.delete(`/api/customers/${id}`)
                .then(() => loadCustomers(document.getElementById('search').value))
                .catch(error => alert('Error al eliminar'));
        }
    }
</script>
@endpush