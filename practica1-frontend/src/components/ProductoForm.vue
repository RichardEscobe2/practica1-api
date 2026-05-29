<script setup>
import { ref, watch } from 'vue'
import { createProducto, updateProducto } from '../services/productoService'

const props = defineProps({
  productoEdit: {
    type: Object,
    default: null
  }
})

const emit = defineEmits(['producto-guardado', 'cancelar-edicion'])

const form = ref({
  id: null,
  nombre: '',
  descripcion: '',
  precio: 0,
  stock: 0
})

const mensajeExito = ref('')
const mensajeError = ref('')

// 1. PRIMERO DECLARAMOS LA FUNCIÓN DE RESETEAR
const resetearFormulario = () => {
  form.value = { id: null, nombre: '', descripcion: '', precio: 0, stock: 0 }
}

// 2. DESPUÉS DECLARAMOS EL WATCH (Así cuando se ejecute de inmediato, ya conocerá la función de arriba)
watch(() => props.productoEdit, (nuevoValor) => {
  if (nuevoValor) {
    form.value = { ...nuevoValor }
  } else {
    resetearFormulario()
  }
}, { immediate: true })

// 3. LAS DEMÁS FUNCIONES PUEDEN QUEDAR ABAJO
const guardar = async () => {
  mensajeExito.value = ''
  mensajeError.value = ''

  try {
    if (form.value.id) {
      await updateProducto(form.value.id, form.value)
      mensajeExito.value = '¡Producto actualizado correctamente!'
    } else {
      await createProducto(form.value)
      mensajeExito.value = '¡Producto creado correctamente!'
    }
    resetearFormulario()
    emit('producto-guardado')
  } catch (error) {
    mensajeError.value = 'Ocurrió un error al intentar guardar el producto. Verifica los datos.'
    console.error(error)
  }
}

const cancelar = () => {
  resetearFormulario()
  emit('cancelar-edicion')
}
</script>