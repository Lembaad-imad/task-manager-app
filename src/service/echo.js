import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

/**
 * Configures Laravel Echo with Pusher for real-time event broadcasting.
 * Handles private and presence channels with authentication using the stored token.
 */
export const echo = new Echo({
  broadcaster: "pusher",
  key: "bc9bce27a75ef7175433",  
  cluster: "eu",                 
  forceTLS: true,               
  authEndpoint: "http://localhost:8000/broadcasting/auth", 
  auth: {
    headers: {
      Authorization: `Bearer ${localStorage.getItem("token")}`, 
      Accept: "application/json",
    },
  },
});
