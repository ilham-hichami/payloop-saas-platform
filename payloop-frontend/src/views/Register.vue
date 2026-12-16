import api from "@/api/axios";

async function register() {
  try {
    const response = await api.post("/register", {
      name: name.value,
      email: email.value,
      password: password.value,
    });

    console.log(response.data);
  } catch (error) {
    console.error(error.response?.data || error);
  }
}