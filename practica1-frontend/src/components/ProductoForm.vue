<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  productoAEditar: Object
});

const emit = defineEmits(['guardar', 'cancelar']);

const form = ref({
  nombre: '',
  descripcion: '',
  precio: 0,
  stock: 0
});

// CORRECCIÓN: Movimos la función aquí arriba para que el watch ya la conozca cuando inicie
const limpiarFormulario = () => {
  form.value = { nombre: '', descripcion: '', precio: 0, stock: 0 };
};

// Ahora el watch ya puede llamarla de inmediato sin romper nada
watch(() => props.productoAEditar, (nuevoVal) => {
  if (nuevoVal) {
    form.value = { ...nuevoVal };
  } else {
    limpiarFormulario();
  }
}, { immediate: true });

const guardar = () => {
  emit('guardar', form.value);
  limpiarFormulario();
};
</script>

<template>
  <div class="formulario-caja">
    <h3>{{ productoAEditar ? 'Editar Producto' : 'Nuevo Producto' }}</h3>
    <form @submit.prevent="guardar">
      <div>
        <label>Nombre:</label>
        <input v-model="form.nombre" type="text" required />
      </div>
      <div>
        <label>Descripción:</label>
        <textarea v-model="form.descripcion"></textarea>
      </div>
      <div>
        <label>Precio:</label>
        <input v-model="form.precio" type="number" step="0.01" required />
      </div>
      <div>
        <label>Stock:</label>
        <input v-model="form.stock" type="number" required />
      </div>
      <button type="submit" class="btn-guardar">{{ productoAEditar ? 'Actualizar' : 'Crear' }}</button>
      <button type="button" @click="$emit('cancelar')" v-if="productoAEditar">Cancelar</button>
    </form>
  </div>
</template>

<style scoped>
.formulario-caja { border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; border-radius: 8px;}
input, textarea { width: 100%; margin-bottom: 10px; padding: 5px; }
button { padding: 8px 12px; margin-right: 5px; cursor: pointer; }
.btn-guardar { background-color: #4CAF50; color: white; border: none; }
</style>