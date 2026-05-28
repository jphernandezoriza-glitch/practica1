<script setup>
import { ref, onMounted } from 'vue';
import { getProductos, createProducto, updateProducto, deleteProducto } from './services/productoService';
import ProductosList from './components/ProductosList.vue';
import ProductoForm from './components/ProductoForm.vue';

const productos = ref([]);
const productoSeleccionado = ref(null);
const mensaje = ref('');

// Cargar productos al iniciar
const cargarProductos = async () => {
  try {
    const response = await getProductos();
    productos.value = response.data;
  } catch (error) {
    mostrarMensaje('Error al cargar los productos', true);
  }
};

onMounted(() => {
  cargarProductos();
});

// Manejar creación o actualización
const guardarProducto = async (producto) => {
  try {
    if (producto.id) {
      await updateProducto(producto.id, producto);
      mostrarMensaje('Producto actualizado correctamente');
    } else {
      await createProducto(producto);
      mostrarMensaje('Producto creado correctamente');
    }
    productoSeleccionado.value = null; // Limpiar selección
    cargarProductos(); // Recargar lista
  } catch (error) {
    mostrarMensaje('Error al guardar el producto', true);
  }
};

// Preparar edición
const seleccionarParaEditar = (producto) => {
  productoSeleccionado.value = { ...producto };
};

// Eliminar producto
const borrarProducto = async (id) => {
  if (confirm('¿Estás seguro de eliminar este producto?')) {
    try {
      await deleteProducto(id);
      mostrarMensaje('Producto eliminado correctamente');
      cargarProductos();
    } catch (error) {
      mostrarMensaje('Error al eliminar el producto', true);
    }
  }
};

// Cancelar edición
const cancelarEdicion = () => {
  productoSeleccionado.value = null;
};

// Sistema de mensajes simples
const mostrarMensaje = (texto, esError = false) => {
  mensaje.value = { texto, esError };
  setTimeout(() => mensaje.value = '', 3000); // Ocultar después de 3 segundos
};
</script>

<template>
  <main class="contenedor">
    <h1>Administrador de Catálogo</h1>
    
    <div v-if="mensaje" :class="['alerta', mensaje.esError ? 'error' : 'exito']">
      {{ mensaje.texto }}
    </div>

    <ProductoForm 
      :productoAEditar="productoSeleccionado" 
      @guardar="guardarProducto" 
      @cancelar="cancelarEdicion" 
    />

    <ProductosList 
      :productos="productos" 
      @editar="seleccionarParaEditar" 
      @eliminar="borrarProducto" 
    />
  </main>
</template>

<style>
body { font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px; }
.contenedor { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
.alerta { padding: 10px; margin-bottom: 15px; border-radius: 5px; text-align: center; font-weight: bold; }
.exito { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
</style>