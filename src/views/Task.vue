<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 to-purple-50 p-4">
    <!-- Header -->
    <header class="flex items-center justify-between bg-white shadow rounded-2xl p-4 mb-6">
      <div class="text-xl font-bold">Tasks</div>
      <div class="flex items-center gap-4">
        <!-- Notification Icon -->
        <button class="relative" @click="hasNewTask = false">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
          </svg>
          <span v-if="hasNewTask" class="absolute top-0 right-0 inline-block w-2 h-2 bg-red-500 rounded-full"></span>
        </button>

        <!-- User Info -->
        <div class="flex items-center gap-3">
          <span>{{ user?.full_name }}</span>
          <img
            v-if="user?.image_url"
            :src="user.image_url"
            alt="Profile"
            class="w-10 h-10 rounded-full object-cover"
          />
          <div v-else class="w-10 h-10 rounded-full bg-gray-300"></div>
        </div>

        <button @click="logout" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-all">
          Logout
        </button>
      </div>
    </header>

    <Card class="p-4 mb-6 shadow rounded-2xl">
      <div class="flex gap-2">
        <Input
          v-model="newTask"
          placeholder="New task title"
          class="flex-1"
        />
        <Button
          @click="addTask"
          class="bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 transition-all"
        >
          Add
        </Button>
      </div>
    </Card>

    <div class="space-y-3">
      <Card
        v-for="task in tasks"
        :key="task.id"
        class="flex items-center justify-between p-4 shadow rounded-2xl"
      >
        <div class="flex items-center gap-3">
          <input
            type="checkbox"
            v-model="task.is_completed"
            @change="toggleComplete(task)"
            class="toggle"
          />
          <span :class="{ 'line-through text-gray-400': task.is_completed }">
            {{ task.title }}
          </span>
        </div>

        <div class="flex gap-2">
          <Button @click="editTask(task)" variant="outline" size="sm">
            Edit
          </Button>
          <Button @click="removeTask(task.id)" variant="destructive" size="sm">
            Delete
          </Button>
        </div>
      </Card>
    </div>

    <div
      v-if="editingTask"
      class="fixed inset-0 bg-black bg-opacity-30 flex items-center justify-center"
    >
      <Card class="p-4 w-96">
        <h2 class="text-lg font-bold mb-2">Edit Task</h2>
        <Input v-model="editingTask.title" class="w-full mb-3" />
        <div class="flex justify-end gap-2">
          <Button
            @click="updateTaskConfirm"
            class="bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 transition-all"
          >
            Save
          </Button>
          <Button @click="editingTask = null" variant="outline">
            Cancel
          </Button>
        </div>
      </Card>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import * as TaskService from "../service/TaskService";
import axios from "axios";
import { Card } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { echo } from "../service/echo";

const tasks = ref([]);
const newTask = ref("");
const editingTask = ref(null);
const user = ref(null);
const hasNewTask = ref(false);

const fetchTasks = async () => {
  const { data } = await TaskService.getTasks();
  tasks.value = Array.isArray(data) ? data : Object.values(data);
};

const fetchUser = async () => {
  try {
    const token = localStorage.getItem("token");
    const response = await axios.get("http://localhost:8000/api/auth/user", {
      headers: { Authorization: `Bearer ${token}` },
    });
    user.value = response.data;

    echo.private(`user.${user.value.id}`)
      .listen('TaskCreated', (e) => {
          tasks.value.push(e.task);
          hasNewTask.value = true; 
          console.log("New task via socket:", e.task);
      });

  } catch (err) {
    console.error("Failed to fetch user:", err);
  }
};

// Logout
const logout = () => {
  localStorage.removeItem("token");
  window.location.href = "/login";
};

const addTask = async () => {
  if (!newTask.value.trim()) return;
  const { data } = await TaskService.createTask({
    title: newTask.value,
    is_completed: false,
  });
  tasks.value.push(data);
  newTask.value = "";
};

const removeTask = async (id) => {
  await TaskService.deleteTask(id);
  tasks.value = tasks.value.filter((t) => t.id !== id);
};

const toggleComplete = async (task) => {
  await TaskService.updateTask(task.id, { ...task, is_completed: task.is_completed });
};

const editTask = (task) => {
  editingTask.value = { ...task };
};

const updateTaskConfirm = async () => {
  await TaskService.updateTask(editingTask.value.id, editingTask.value);
  const index = tasks.value.findIndex((t) => t.id === editingTask.value.id);
  tasks.value[index] = { ...editingTask.value };
  editingTask.value = null;
};

onMounted(() => {
  fetchTasks();
  fetchUser();
  echo.connector.pusher.connection.bind('connected', () => {
    console.log("✅ Pusher connected!");
});

echo.connector.pusher.connection.bind('error', (err) => {
    console.error("❌ Pusher connection error:", err);
});

});
</script>

