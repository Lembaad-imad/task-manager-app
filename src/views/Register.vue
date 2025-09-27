<template>
  <div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-blue-100 to-purple-100 p-4">
    <Card class="w-full max-w-md shadow-xl rounded-2xl">
      <CardHeader class="flex flex-col items-center gap-2">
        <CardTitle class="text-3xl font-bold text-center">Register</CardTitle>
        <CardDescription class="text-center text-gray-600">
          Create your account
        </CardDescription>
      </CardHeader>

      <CardContent class="mt-4">
        <form @submit.prevent="handleRegister" class="space-y-4">
          <div>
            <Label for="full_name">Full Name</Label>
            <Input
              id="full_name"
              v-model="form.full_name"
              placeholder="Your full name"
              required
            />
          </div>

          <div>
            <Label for="email">Email</Label>
            <Input
              id="email"
              type="email"
              v-model="form.email"
              placeholder="you@example.com"
              required
            />
          </div>

          <div>
            <Label for="phone">Phone Number</Label>
            <Input
              id="phone"
              v-model="form.phone_number"
              placeholder="+212..."
              required
            />
          </div>

          <div>
            <Label for="address">Address</Label>
            <Input
              id="address"
              v-model="form.address"
              placeholder="Your address"
              required
            />
          </div>

          <div>
            <Label for="password">Password</Label>
            <Input
              id="password"
              type="password"
              v-model="form.password"
              placeholder="••••••••"
              required
            />
          </div>

          <div>
            <Label for="image">Profile Image</Label>
            <Input id="image" type="file" @change="handleImageUpload" />
          </div>

          <Button
            type="submit"
            class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 transition-all"
          >
            Register
          </Button>
        </form>

        <Button
          variant="outline"
          @click="goToLogin"
          class="w-full mt-3 border-blue-500 text-blue-500 hover:bg-blue-50 transition-all"
        >
          Already have an account? Login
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

const form = ref({
  full_name: "",
  email: "",
  phone_number: "",
  address: "",
  password: "",
  image: null,
});
const router = useRouter();
const error = ref(null);

const handleImageUpload = (event) => {
  form.value.image = event.target.files[0];
};

const handleRegister = async () => {
  try {
    const formData = new FormData();
    for (let key in form.value) {
      formData.append(key, form.value[key]);
    }

    const response = await axios.post(
      "http://localhost:8000/api/auth/register",
      formData,
      {
        headers: { "Content-Type": "multipart/form-data" },
      }
    );

    console.log("Registered:", response.data);
    error.value = null;
    router.push("/task");
  } catch (err) {
    error.value = err.response?.data?.message || "Registration failed";
  }
};

const goToLogin = () => router.push("/login");
</script>
