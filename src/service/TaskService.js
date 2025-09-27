import axios from "axios";

const API_URL = "http://localhost:8000/api/tasks";
const getToken = () => localStorage.getItem("token");

const authHeader = () => {
  const token = getToken();
  if (!token) throw new Error("No token found. Please login.");
  return { Authorization: `Bearer ${token}` };
};

export const getTasks = () => axios.get(API_URL, { headers: authHeader() });
export const createTask = (task) => axios.post(API_URL, task, { headers: authHeader() });
export const updateTask = (id, task) => axios.put(`${API_URL}/${id}`, task, { headers: authHeader() });
export const deleteTask = (id) => axios.delete(`${API_URL}/${id}`, { headers: authHeader() });
