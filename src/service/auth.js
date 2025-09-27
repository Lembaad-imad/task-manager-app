import { defineStore } from "pinia";

/**
 * Pinia store to manage authentication state.
 * Handles user info, token storage, and logout functionality.
 */
export const useAuthStore = defineStore("auth", {
  state: () => ({
    user: null,   
    token: null, 
  }),
  actions: {
    /**
     * Sets the authenticated user and token.
     * Saves both to localStorage for persistence across sessions.
     * @param {Object} userData - Contains user and token
     */
    setUser(userData) {
      this.user = userData.user;
      this.token = userData.token;
      localStorage.setItem("user", JSON.stringify(this.user));
      localStorage.setItem("token", this.token);
    },

    /**
     * Loads user and token from localStorage if available.
     * Useful for keeping user logged in after page refresh.
     */
    loadFromStorage() {
      const savedUser = localStorage.getItem("user");
      const savedToken = localStorage.getItem("token");
      if (savedUser && savedToken) {
        this.user = JSON.parse(savedUser);
        this.token = savedToken;
      }
    },

    /**
     * Logs out the current user.
     * Clears state and removes stored credentials from localStorage.
     */
    logout() {
      this.user = null;
      this.token = null;
      localStorage.removeItem("user");
      localStorage.removeItem("token");
    },
  },
});
