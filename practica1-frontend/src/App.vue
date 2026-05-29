<script setup>
import { ref } from 'vue'
// ¡TE FALTABAN ESTAS DOS LÍNEAS DE AQUÍ ABAJO! ⬇️
import ProductoForm from './components/ProductoForm.vue'
import ProductosList from './components/ProductosList.vue'

// Referencia para comunicarnos con el componente de la lista
const listaComponente = ref(null)

// Estado que almacena temporalmente el producto que se va a mandar a editar
const productoSeleccionado = ref(null)

// Cuando en la lista den clic en "Editar", guardamos el producto aquí para mandarlo al formulario
const capturarEditar = (producto) => {
  productoSeleccionado.value = producto
}

const actualizarTabla = () => {
  productoSeleccionado.value = null
  if (listaComponente.value) {
    listaComponente.value.cargarProductos()
  }
}

const limpiarEdicion = () => {
  productoSeleccionado.value = null
}
</script>

<template>
  <div id="app-container" style="max-width: 1000px; margin: 0 auto; padding: 20px;">
    <h1 style="text-align: center; font-family: sans-serif; color: #333;">Sistema CRUD de Productos</h1>
    <hr style="margin-bottom: 30px;" />
    
    <ProductoForm 
      :productoEdit="productoSeleccionado" 
      @producto-guardado="actualizarTabla"
      @cancelar-edicion="limpiarEdicion"
    />

    <br /><br />

    <ProductosList 
      ref="listaComponente" 
      @editar-producto="capturarEditar" 
    />
  </div>
</template>