import axios from 'axios'

const api = axios.create({
  baseURL: 'http://localhost/api', // Update this if you're using Docker
  //withCredentials: false,
})

api.interceptors.request.use(config => {
  const token = localStorage.getItem('token')
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

export default api
