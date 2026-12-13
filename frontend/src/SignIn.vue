<script setup>
import { ref } from "vue";
import { useRoute, useRouter } from "vue-router";
import { getCurrentUser, login } from "./api.js";
import { currentUser } from "./auth.js";

const route = useRoute();
const router = useRouter();
const email = ref("");
const password = ref("");
const message = ref("");
const submitting = ref(false);

async function handleLogin() {
  submitting.value = true;
  message.value = "";

  try {
    const response = await login(email.value, password.value);//resonse {token :"" , role : " "}

    const token = response.token;
     const user = await getCurrentUser(token);

    sessionStorage.setItem("authToken", token);
    currentUser.value = user;

    const redirect = route.query.redirect;
    const destination =
      typeof redirect === "string" &&
      redirect.startsWith("/") &&
      !redirect.startsWith("//")
        ? redirect
        : "/";

    await router.replace(destination);
  } catch (error) {
    message.value = error.response?.data?.message ?? "Sign in failed.";
  } finally {
    submitting.value = false;
  }
}
</script>

<template>
  <section class="page-panel sign-in-panel">
    <h1>Sign in</h1>

    <form @submit.prevent="handleLogin" class="stacked-form">
      <label for="email">Email</label>
      <input id="email" v-model="email" type="email" required />

      <label for="password">Password</label>
      <input id="password" v-model="password" type="password" required />

      <button type="submit" :disabled="submitting">Sign in</button>
    </form>

    <p v-if="message" role="alert">{{ message }}</p>
  </section>
</template>
