function SectionHeading({ eyebrow, title }) {
  return h(
    "div",
    { className: "mb-12" },
    h("span", { className: "font-mono text-xs text-keyword" }, "// " + eyebrow),
    h("h2", { className: "font-display font-bold text-3xl sm:text-4xl text-ink mt-2" }, title),
    h("div", { className: "w-10 h-0.5 bg-ink mt-4" })
  );
}
