const SKILL_STYLE = {
  keyword: "bg-keyword-soft text-keyword",
  string: "bg-string-soft text-string",
  func: "bg-func-soft text-func",
  tag: "bg-tag-soft text-tag",
};

function Skills() {
  return h(
    "section",
    { id: "skills", className: "py-24 px-4 sm:px-6 bg-paper-dim/60 border-y border-line" },
    h(
      "div",
      { className: "max-w-6xl mx-auto" },
      h(SectionHeading, { eyebrow: "skills.json", title: "Technical Skills" }),
      h(
        "div",
        { className: "grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4" },
        PROFILE.skills.map((s) =>
          h(
            "div",
            {
              key: s.name,
              className:
                "rounded-lg border border-line bg-surface p-5 text-center space-y-3 hover:-translate-y-1 hover:shadow-md transition-all duration-300",
            },
            h(
              "span",
              { className: "w-11 h-11 mx-auto rounded-md flex items-center justify-center text-xl " + SKILL_STYLE[s.type] },
              h("i", { className: s.icon })
            ),
            h("h3", { className: "font-mono text-xs font-medium text-ink" }, s.name)
          )
        )
      )
    )
  );
}
