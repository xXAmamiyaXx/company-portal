import { useState, useEffect } from "react";
import { useNavigate } from "react-router-dom";
import api from "../api/api.js";
import { useAuth } from "../context/AuthContext.jsx";
import "../styles/Login.css";
import "../styles/theme.css";

export default function LoginPage() {
  const navigate = useNavigate();
  const { login } = useAuth();
  const [companies, setCompanies] = useState([]);
  const [form, setForm] = useState({ username: "", password: "", company_code: "" });
  const [error, setError] = useState("");
  const [showPassword, setShowPassword] = useState(false);

  useEffect(() => {
    api
      .get("/companies")
      .then((res) => setCompanies(res.data))
      .catch(() => setError("Failed to load companies."));
  }, []);

  const handleSubmit = async (e) => {
    e.preventDefault();
    try {
      const res = await api.post("/login", form);
      const { token, user, company } = res.data;

      login(token, user, company);

      // Apply theme
      document.documentElement.style.setProperty("--primary", company.primary_color);
      document.documentElement.style.setProperty("--accent", company.accent_color || "#ffffff");

      // Add this line to tag the <html> with the company code
      document.documentElement.setAttribute("data-company", company.code);

      navigate("/dashboard");
    } catch (err) {
      setError("Invalid credentials or company mismatch.");
    }
  };

  return (
    <div className="login-container">
      <form onSubmit={handleSubmit} className="login-form">
        <div
          className="logIn-header"
          style={{
            display: "flex",
            flexDirection: "column",
            alignItems: "center",
            justifyContent: "center",
            marginBottom: "20px",
            gap: "10px",
          }}
        >
          <img
            src="https://cdn-icons-png.flaticon.com/512/7111/7111095.png"
            alt="Company Logo"
            className="logo"
            width={70}
            height={70}
          />
          <h2>Company Portal</h2>
        </div>

        {error && <p className="error">{error}</p>}

        <select
          required
          value={form.company_code}
          onChange={(e) => setForm({ ...form, company_code: e.target.value })}
        >
          <option value="">Select Company</option>
          {companies.map((c) => (
            <option key={c.code} value={c.code}>
              {c.name}
            </option>
          ))}
        </select>

        <input
          type="text"
          placeholder="Username"
          value={form.username}
          onChange={(e) => setForm({ ...form, username: e.target.value })}
          required
        />

        {/* Password Field with Eye Toggle */}
        <div className="password-wrapper">
          <input
            type={showPassword ? "text" : "password"}
            placeholder="Password"
            value={form.password}
            onChange={(e) => setForm({ ...form, password: e.target.value })}
            required
          />
          <i
            className={`bi ${showPassword ? "bi-eye-slash-fill" : "bi-eye-fill"} toggle-password`}
            onClick={() => setShowPassword((prev) => !prev)}
            title={showPassword ? "Hide password" : "Show password"}
          ></i>
        </div>

        <button type="submit">Login</button>
      </form>
    </div>
  );
}
