<template>
  <div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-blue-100 to-purple-100 p-4">
    <Card class="w-full max-w-md shadow-xl rounded-2xl">
      <CardHeader class="flex flex-col items-center gap-2">
        <CardTitle class="text-3xl font-bold text-center">Login</CardTitle>
        <CardDescription class="text-center text-gray-600">
          Enter your credentials to continue
        </CardDescription>
      </CardHeader>

      <CardContent class="mt-4">
        <form @submit.prevent="handleLogin" class="space-y-4">
          <div>
            <Label for="email">Email</Label>
            <Input
              id="email"
              type="email"
              v-model="email"
              placeholder="you@example.com"
              required
            />
          </div>

          <div>
            <Label for="password">Password</Label>
            <Input
              id="password"
              type="password"
              v-model="password"
              placeholder="••••••••"
              required
            />
          </div>

          <Button
            type="submit"
            class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 transition-all"
          >
            Login
          </Button>
        </form>

        <Button
          variant="outline"
          @click="goToRegister"
          class="w-full mt-3 border-blue-500 text-blue-500 hover:bg-blue-50 transition-all"
        >
          Don't have an account? Register
        </Button>

        <p v-if="error" class="text-red-500 mt-3 text-center">{{ error }}</p>
      </CardContent>
    </Card>
  </div>
</template>

<script setup>
import { ref } from "vue";
import axios from "axios";
import { useRouter } from "vue-router";

import {
  Card,
  CardHeader,
  CardTitle,
  CardDescription,
  CardContent,
} from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";

const router = useRouter();
const email = ref("");
const password = ref("");
const error = ref("");

const handleLogin = async () => {
  error.value = "";
  try {
    const response = await axios.post("http://localhost:8000/api/auth/login", {
      email: email.value,
      password: password.value,
    });

    const token = response.data.token;
    localStorage.setItem("token", token);
    axios.defaults.headers.common["Authorization"] = `Bearer ${token}`;

    router.push("/task");
  } catch (err) {
    console.error(err.response?.data);
    error.value = err.response?.data?.message || "Login failed!";
  }
};

const goToRegister = () => {
  router.push("/register");
};
</script>
