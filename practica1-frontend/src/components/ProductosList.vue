<script setup>
defineProps({
  productos: Array
});

defineEmits(['editar', 'eliminar']);
</script>

<template>
  <div>
    <h3>Lista de Productos</h3>
    <table border="1" width="100%" cellspacing="0" cellpadding="8">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Precio</th>
          <th>Stock</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="producto in productos" :key="producto.id">
          <td>{{ producto.id }}</td>
          <td>{{ producto.nombre }}</td>
          <td>{{ producto.descripcion }}</td>
          <td>${{ producto.precio }}</td>
          <td>{{ producto.stock }}</td>
          <td>
            <button @click="$emit('editar', producto)" class="btn-editar">Editar</button>
            <button @click="$emit('eliminar', producto.id)" class="btn-eliminar">Eliminar</button>
          </td>
        </tr>
        <tr v-if="productos.length === 0">
          <td colspan="6" style="text-align: center;">No hay productos registrados.</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<style scoped>
table { text-align: left; border-collapse: collapse; margin-top: 10px; }
th { background-color: #f4f4f4; }
button { padding: 5px 10px; cursor: pointer; }
.btn-editar { background-color: #2196F3; color: white; border: none; margin-right: 5px; }
.btn-eliminar { background-color: #f44336; color: white; border: none; }
</style>