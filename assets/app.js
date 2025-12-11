const recipes = Array.isArray(window.RECIPES) ? window.RECIPES : [];

const ingredientsInput = document.querySelector("#ingredients");
const dietSelect = document.querySelector("#diet");
const keywordToggle = document.querySelector("#keywordSearch");
const btnRecommend = document.querySelector("#btnRecommend");
const btnReset = document.querySelector("#btnReset");
const resultsList = document.querySelector("#resultsList");
const resultSummary = document.querySelector("#resultSummary");
const quickIngredientsEl = document.querySelector("#quickIngredients");
const presetButtonsEl = document.querySelector("#presetButtons");
const statTotalEl = document.querySelector("#statTotal");
const statVegEl = document.querySelector("#statVeg");
const statVeganEl = document.querySelector("#statVegan");
const statGFEl = document.querySelector("#statGF");

const QUICK_INGREDIENTS = [
  "ayam",
  "telur",
  "bawang putih",
  "bawang merah",
  "wortel",
  "kecap asin",
  "minyak zaitun",
  "cabai",
  "nasi",
  "tahu",
  "oat",
  "tomat",
  "jahe",
  "santan",
  "keju",
  "paprika",
  "brokoli",
  "bayam",
  "kentang",
  "daun bawang",
  "seledri",
  "jamur",
  "tepung terigu",
  "gula",
  "susu",
  "mentega",
  "saus tiram",
  "kecap manis",
  "lada hitam",
  "lemon",
  "jeruk nipis",
  "ikan",
  "udang",
  "cabai rawit",
  "stroberi",
  "pisang",
];

const PRESETS = [
  { label: "Comfort cepat", ingredients: ["nasi", "telur", "kecap manis", "bawang"], diet: "" },
  { label: "Vegan ringkas", ingredients: ["kacang arab", "tomat", "peterseli"], diet: "vegan" },
  { label: "High protein", ingredients: ["ayam", "brokoli", "wortel", "jahe"], diet: "" },
  { label: "Gluten-free segar", ingredients: ["ikan", "jeruk nipis", "cabai"], diet: "gluten-free" },
  { label: "Sarapan manis", ingredients: ["oat", "pisang", "madu"], diet: "vegetarian" },
  { label: "Pasta simple", ingredients: ["spaghetti", "bawang putih", "cabai"], diet: "vegetarian" },
  { label: "Tumis kilat", ingredients: ["tahu", "paprika", "bawang bombay", "saus tiram"], diet: "vegetarian" },
  { label: "Pedas wfh", ingredients: ["nasi", "cabai rawit", "ayam", "bawang putih"], diet: "" },
];

function normalize(text) {
  return text
    .toLowerCase()
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .trim();
}

function splitIngredients(text) {
  return normalize(text)
    .split(/[,\n]/)
    .map((item) => item.trim())
    .filter(Boolean);
}

function scoreRecipe(recipe, userIngredients, includeDescription) {
  const recipeIngredients = recipe.ingredients.map(normalize);
  const matched = userIngredients.filter((inputIng) =>
    recipeIngredients.some((ri) => ri.includes(inputIng) || inputIng.includes(ri))
  );

  let keywordHit = 0;
  if (includeDescription) {
    const blob = normalize(recipe.description + " " + recipe.title);
    userIngredients.forEach((ing) => {
      if (ing.length > 2 && blob.includes(ing)) keywordHit += 1;
    });
  }

  const score = matched.length + keywordHit * 0.5;
  return { score, matched };
}

function dietMatch(recipeDiet, selectedDiet) {
  if (!selectedDiet) return true;
  return recipeDiet.includes(selectedDiet);
}

function classifyScore(score) {
  if (score >= 4) return "high";
  if (score >= 2) return "mid";
  return "low";
}

function render(recResults, totalInput) {
  resultsList.innerHTML = "";
  if (!recResults.length) {
    resultSummary.textContent = "Tidak ada hasil. Coba tambahkan bahan atau longgarkan filter.";
    resultsList.innerHTML = `<div class="empty">Belum ada resep yang cocok.</div>`;
    return;
  }

  const bestScore = recResults[0].score;
  resultSummary.textContent = `Menemukan ${recResults.length} resep. Skor terbaik: ${bestScore.toFixed(
    1
  )} dari ${totalInput} bahan yang kamu masukkan.`;

  recResults.forEach(({ recipe, score, matched }) => {
    const level = classifyScore(score);
    const dietTags = recipe.diet.length
      ? recipe.diet.map((d) => `<span class="chip muted">${d}</span>`).join("")
      : `<span class="chip muted">tidak spesifik</span>`;

    const matchedList = matched.length
      ? matched.map((m) => `<span class="chip">${m}</span>`).join("")
      : `<span class="chip muted">Belum ada kecocokan langsung</span>`;

    const ingredientList = recipe.ingredients
      .map((ing) => `<span class="chip">${ing}</span>`)
      .join("");

    resultsList.insertAdjacentHTML(
      "beforeend",
      `
      <article class="recipe">
        <div class="recipe-header">
          <div class="recipe-thumb">
            <img src="${recipe.image || "https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=60"}" alt="${recipe.title}" loading="lazy">
          </div>
          <div>
            <h3>${recipe.title}</h3>
            <p class="desc">${recipe.description}</p>
          </div>
          <div class="score ${level}">${score.toFixed(1)}</div>
        </div>
        <div class="chips" style="margin-bottom:8px">${dietTags}</div>
        <p class="desc" style="margin: 0 0 6px;">Bahan cocok:</p>
        <div class="chips" style="margin-bottom:8px">${matchedList}</div>
        <p class="desc" style="margin: 0 0 6px;">Daftar bahan resep:</p>
        <div class="chips">${ingredientList}</div>
      </article>
    `
    );
  });
}

function handleRecommend() {
  const userIngredients = splitIngredients(ingredientsInput.value);
  const selectedDiet = dietSelect.value;
  const includeDescription = keywordToggle.checked;

  if (!userIngredients.length) {
    resultSummary.textContent = "Masukkan minimal satu bahan untuk memulai.";
    resultsList.innerHTML = `<div class="empty">Isi daftar bahan terlebih dahulu.</div>`;
    return;
  }

  const results = recipes
    .filter((r) => dietMatch(r.diet, selectedDiet))
    .map((recipe) => {
      const { score, matched } = scoreRecipe(recipe, userIngredients, includeDescription);
      return { recipe, score, matched };
    })
    .filter((r) => r.score > 0)
    .sort((a, b) => b.score - a.score);

  render(results, userIngredients.length);
}

function handleReset() {
  ingredientsInput.value = "";
  dietSelect.value = "";
  keywordToggle.checked = true;
  resultsList.innerHTML = `<div class="empty">Belum ada pencarian.</div>`;
  resultSummary.textContent = "Belum ada pencarian.";
}

function appendIngredientToInput(name) {
  const currentList = splitIngredients(ingredientsInput.value);
  const target = normalize(name);
  const already = currentList.some((ing) => ing === target);
  if (already) {
    alert("bahan ini sudah ada!");
    return;
  }
  const next = currentList.length ? `${ingredientsInput.value.trim()}, ${name}` : name;
  ingredientsInput.value = next;
  ingredientsInput.focus();
}

function renderQuickIngredients() {
  if (!quickIngredientsEl) return;
  quickIngredientsEl.innerHTML = "";
  QUICK_INGREDIENTS.forEach((ing) => {
    const span = document.createElement("span");
    span.className = "chip clickable";
    span.textContent = ing;
    span.addEventListener("click", () => appendIngredientToInput(ing));
    quickIngredientsEl.appendChild(span);
  });
}

function renderPresets() {
  if (!presetButtonsEl) return;
  presetButtonsEl.innerHTML = "";
  PRESETS.forEach((preset) => {
    const btn = document.createElement("button");
    btn.className = "preset-btn";
    btn.textContent = preset.label;
    btn.addEventListener("click", () => {
      ingredientsInput.value = preset.ingredients.join(", ");
      dietSelect.value = preset.diet;
      handleRecommend();
    });
    presetButtonsEl.appendChild(btn);
  });
}

function updateStats() {
  if (!statTotalEl) return;
  const total = recipes.length;
  const veg = recipes.filter((r) => r.diet.includes("vegetarian")).length;
  const vegan = recipes.filter((r) => r.diet.includes("vegan")).length;
  const gf = recipes.filter((r) => r.diet.includes("gluten-free")).length;
  statTotalEl.textContent = total;
  statVegEl.textContent = veg;
  statVeganEl.textContent = vegan;
  statGFEl.textContent = gf;
}

btnRecommend.addEventListener("click", handleRecommend);
btnReset.addEventListener("click", handleReset);

ingredientsInput.addEventListener("keydown", (e) => {
  if (e.key === "Enter" && (e.metaKey || e.ctrlKey)) {
    handleRecommend();
  }
});

// Render awal
handleReset();
renderQuickIngredients();
renderPresets();
updateStats();

