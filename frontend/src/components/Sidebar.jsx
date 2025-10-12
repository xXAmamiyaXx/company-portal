import { useState, useEffect } from "react";

export default function Sidebar({ modules = [], sidebarOpen, onModuleSelect }) {
  const [searchTerm, setSearchTerm] = useState("");
  const [expandedModules, setExpandedModules] = useState({});

  // Automatically expand modules that match search
  useEffect(() => {
    const term = searchTerm.trim().toLowerCase();

    if (term === "") {
      setExpandedModules({});
      return;
    }

    const newExpanded = {};
    modules.forEach((mod) => {
      const modMatch = mod.name.toLowerCase().includes(term);
      const subMatch = mod.submodules?.some((sub) =>
        sub.name.toLowerCase().includes(term)
      );
      if (modMatch || subMatch) newExpanded[mod.id] = true;
    });

    setExpandedModules(newExpanded);
  }, [searchTerm, modules]);

  const toggleModule = (moduleId) => {
    setExpandedModules((prev) => ({
      ...prev,
      [moduleId]: !prev[moduleId],
    }));
  };

  // Filter modules by search term
  const filteredModules = modules
    .map((mod) => ({
      ...mod,
      submodules: mod.submodules?.filter((sub) =>
        sub.name.toLowerCase().includes(searchTerm.toLowerCase())
      ),
    }))
    .filter(
      (mod) =>
        mod.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
        (mod.submodules && mod.submodules.length > 0)
    );

  return (
    <div className={`sidebar ${sidebarOpen ? "visible" : ""}`}>
      {/* 🔍 Search Bar */}
      <div className="sidebar-search">
        <input
          type="text"
          placeholder="Search..."
          value={searchTerm}
          onChange={(e) => setSearchTerm(e.target.value)}
        />
      </div>

      {/* ✅ Render modules safely */}
      {filteredModules.length === 0 ? (
        <p style={{ color: "#aaa" }}>No modules found</p>
      ) : (
        filteredModules.map((mod) => (
          <div key={mod.id} className="module">
            {/* Clickable main module */}
            <p onClick={() => toggleModule(mod.id)}>
              {expandedModules[mod.id] ? "📂" : "📁"} {mod.name}
            </p>

            {/* Submodules (collapsible) */}
            {(expandedModules[mod.id] || searchTerm) && mod.submodules?.length > 0 && (
              <ul className="submodule-list">
                {mod.submodules.map((sub) => (
                  <li key={sub.id} onClick={() => onModuleSelect(sub.name)}>
                    🗂 {sub.name}
                  </li>
                ))}
              </ul>
            )}
          </div>
        ))
      )}
    </div>
  );
}
