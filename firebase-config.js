// Import required Firebase modules
import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-app.js";
import { getAuth } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-auth.js";
import { getFirestore } from "https://www.gstatic.com/firebasejs/10.12.2/firebase-firestore.js";

// Your web app's Firebase configuration
const firebaseConfig = {
  apiKey: "AIzaSyC_kNOppZPQtmZS5X1GszTB8pToXuhsEDo",
  authDomain: "fir-project-4ecc2.firebaseapp.com",
  projectId: "fir-project-4ecc2",
  storageBucket: "fir-project-4ecc2.firebasestorage.app",
  messagingSenderId: "988040063941",
  appId: "1:988040063941:web:80652bf69e0f6e02b7b9ac",
  measurementId: "G-X8HMQD35L8"
};

// Initialize Firebase app
const app = initializeApp(firebaseConfig);

// Export Auth and Firestore for use in other files
export const auth = getAuth(app);
export const db = getFirestore(app);

