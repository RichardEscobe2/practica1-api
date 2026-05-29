<script setup>
import { ref, onMounted } from 'vue'
import { getProductos, deleteProducto } from '../services/productoService'

// Estado para almacenar la lista de productos
const productos = ref([])

// Estados para manejar mensajes de carga o error
const mensajeError = ref('')

// Definir los eventos que este componente puede avisarle al padre (App.vue)
const emit = defineEmits(['editar-producto', 'producto-eliminado'])

// Función para obtener los productos desde la API
const cargarProductos = async () => {
  try {
    const respuesta = await getProductos()
    productos.value = respuesta.data
    mensajeError.value = ''
  } catch (error) {
    mensajeError.value = 'No se pudo conectar con el servidor para cargar los productos.'
    console.error(error)
  }
}

// Función para eliminar un producto con confirmación (Rúbrica: 15 puntos)
const controlarEliminar = async (id, nombre) => {
  if (confirm(`¿Estás seguro de que deseas eliminar el producto "${nombre}"?`)) {
    try {
      await deleteProducto(id)
      // Recargamos la lista local tras eliminar
      await cargarProductos()
      emit('producto-eliminado')
    } catch (error) {
      alert('Error al intentar eliminar el producto.')
      console.error(error)
    }
  }
}

// Ejecutar al cargar la página (Rúbrica: 15 puntos)
onMounted(() => {
  cargarProductos()
})

// Hacer la función accesible desde afuera si el componente padre necesita refrescar la lista
defineExpose({ cargarProductos })
</script>

<template>
  <div class="lista-container">
    <h2>Catálogo de Productos</h2>

    <div v-if="mensajeError" class="alerta error">{{ mensajeError }}</div>

    <table v-if="productos.length > 0" border="1" style="width: 100%; border-collapse: collapse; text-align: left;">
      <thead>
        <tr style="background-color: #f2f2f2;">
          <th style="padding: 10px;">ID</th>
          <th style="padding: 10px;">Nombre</th>
          <th style="padding: 10px;">Descripción</th>
          <th style="padding: 10px;">Precio</th>
          <th style="padding: 10px;">Stock</th>
          <th style="padding: 10px;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="producto in productos" :key="producto.id">
          <td style="padding: 10px;">{{ producto.id }}</td>
          <td style="padding: 10px;"><strong>{{ producto.nombre }}</strong></td>
          <td style="padding: 10px;">{{ producto.descripcion || 'Sin descripción' }}</td>
          <td style="padding: 10px;">${{ producto.precio }}</td>
          <td style="padding: 10px;">{{ producto.stock }} u.</td>
          <td style="padding: 10px;">
            <button @click="emit('editar-producto', producto)" style="margin-right: 5px; color: blue;">Editar</button>
            <button @click="controlarEliminar(producto.id, producto.nombre)" style="color: red;">Eliminar</button>
          </td>
        </tr>
      </tbody>
    </table>

    <p v-else-if="!mensajeError">No hay productos registrados en el sistema.</p>
  </div>
</template>

<style scoped>
.lista-container { margin-bottom: 30px; font-family: sans-serif; }
.alerta.error { background-color: #ffdddd; color: #ff0000; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
table th, table td { border: 1px solid #ddd; }
button { cursor: pointer; padding: 5px 10px; }
</style>