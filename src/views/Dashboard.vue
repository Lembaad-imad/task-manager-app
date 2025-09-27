<template>
  <div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-blue-100 to-purple-100 p-4">
    <Card class="w-full max-w-md shadow-xl rounded-2xl">
      <CardHeader class="flex flex-col items-center gap-2">
   
        <CardTitle class="text-3xl font-bold text-center">Welcome</CardTitle>
        <CardDescription class="text-center text-gray-600">
          Please choose an option to continue
        </CardDescription>
      </CardHeader>

      <CardContent class="flex flex-col gap-4 mt-4">
        <Button
          @click="goToLogin"
          class="w-full bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 transition-all"
        >
          Login
        </Button>
        <Button
          variant="outline"
          @click="goToRegister"
          class="w-full border-blue-500 text-blue-500 hover:bg-blue-50 transition-all"
        >
          Register
        </Button>
      </CardContent>
    </Card>
  </div>
</template>

<script setup>
import { useRouter } from "vue-router";
import {
  Card,
  CardHeader,
  CardTitle,
  CardDescription,
  CardContent,
} from "@/components/ui/card";
import { Button } from "@/components/ui/button";

const router = useRouter();

const goToLogin = () => router.push("/login");
const goToRegister = () => router.push("/register");
</script>
