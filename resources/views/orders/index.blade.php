@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Pedidos</h1>
    <a href="{{ route('orders.create') }}" class="btn btn-primary">Nuevo Pedido</a>
</div>

<div class="mb-3">
    <input type="text" id="search" class="form-control" placeholder="Buscar por número de orden...">
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Número</th>
            <th>Cliente</th>
            <th>Estado</th>
            <th>Total</th>
            <th>Notas</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody id="orders-table">
    </tbody>
</table>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadOrders();

        document.getElementById('search').addEventListener('keyup', function() {
            loadOrders(this.value);
        });
    });

    function loadOrders(search = '') {
        axios.get('/api/orders', { params: { search } })
            .then(response => {
                const tbody = document.getElementById('orders-table');
                tbody.innerHTML = '';
                response.data.forEach(order => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${order.id}</td>
                        <td>${order.orderNumber}</td>
                        <td>${order.customer ? order.customer.fullName : 'N/A'}</td>
                        <td>${order.status}</td>
                        <td>${order.totalAmount}</td>
                        <td>${order.notes || '-'}</td>
                        <td>
                            <a href="/orders/${order.id}/edit" class="btn btn-sm btn-warning">Editar</a>
                            <button class="btn btn-sm btn-danger" onclick="deleteOrder(${order.id})">Eliminar</button>
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            })
            .catch(error => console.error(error));
    }

    function deleteOrder(id) {
        if (confirm('¿Estás seguro de eliminar este pedido?')) {
            axios.delete(`/api/orders/${id}`)
                .then(() => loadOrders(document.getElementById('search').value))
                .catch(error => alert('Error al eliminar'));
        }
    }
</script>
@endpush