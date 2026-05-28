import axios from 'axios'

const api = axios.create({
  baseURL: 'http://localhost:8000/api', // Asegúrate de que coincida con tu puerto de Laravel
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json'
  }
})

export const getProductos = () => api.get('/productos')
export const createProducto = (data) => api.post('/productos', data)
export const updateProducto = (id, data) => api.put(`/productos/${id}`, data)
export const deleteProducto = (id) => api.delete(`/productos/${id}`)