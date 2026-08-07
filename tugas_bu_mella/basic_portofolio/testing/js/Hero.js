function TypedRole() {
  const [text, setText] = useState("");
  const [roleIndex, setRoleIndex] = useState(0);
  const [deleting, setDeleting] = useState(false);

  useEffect(() => {
    const current = PROFILE.roles[roleIndex];
    const speed = deleting ? 35 : 55;
    const pause = 1400;

    const timeout = setTimeout(() => {
      if (!deleting) {
        if (text.length < current.length) {
          setText(current.slice(0, text.length + 1));
        } else {
          setTimeout(() => setDeleting(true), pause);
        }
      } else {
        if (text.length > 0) {
          setText(current.slice(0, text.length - 1));
        } else {
          setDeleting(false);
          setRoleIndex((i) => (i + 1) % PROFILE.roles.length);
        }
      }
    }, speed);

    return () => clearTimeout(timeout);
  }, [text, deleting, roleIndex]);

  return h(
    "span",
    { className: "text-func" },
    '"' + text + '"',
    h("span", { className: "blink-caret text-ink-faint" }, "|")
  );
}

function HeroJsonPanel() {
  const lineNumbers = Array.from({ length: 8 }).map((_, i) =>
    h("span", { key: i, className: "h-6" }, String(i + 1))
  );

  return h(
    "div",
    { className: "rounded-lg border border-line bg-surface shadow-sm overflow-hidden" },
    h(
      "div",
      { className: "flex items-center gap-2 px-4 py-2.5 border-b border-line bg-paper-dim" },
      h("span", { className: "w-2.5 h-2.5 rounded-full bg-tag/60" }),
      h("span", { className: "w-2.5 h-2.5 rounded-full bg-func/60" }),
      h("span", { className: "w-2.5 h-2.5 rounded-full bg-string/60" }),
      h("span", { className: "ml-3 font-mono text-[11px] text-ink-faint" }, "profile.json")
    ),
    h(
      "div",
      { className: "flex text-[13px] sm:text-sm leading-relaxed" },
      h(
        "div",
        { className: "hidden sm:flex flex-col items-end py-5 pl-4 pr-3 text-ink-faint/60 font-mono select-none border-r border-line" },
        lineNumbers
      ),
      h(
        "pre",
        { className: "font-mono px-4 sm:px-5 py-5 overflow-x-auto whitespace-pre-wrap" },
        h("span", { className: "text-ink-faint" }, "{"),
        "\n  ",
        h("span", { className: "text-tag" }, '"name"'),
        ": ",
        h("span", { className: "text-func" }, '"' + PROFILE.name + '"'),
        ",\n  ",
        h("span", { className: "text-tag" }, '"role"'),
        ": ",
        h(TypedRole),
        ",\n  ",
        h("span", { className: "text-tag" }, '"school"'),
        ": ",
        h("span", { className: "text-func" }, '"' + PROFILE.school + '"'),
        ",\n  ",
        h("span", { className: "text-tag" }, '"focus"'),
        ": [",
        h("span", { className: "text-string" }, '"Web Dev"'),
        ", ",
        h("span", { className: "text-string" }, '"Presentation Design"'),
        ", ",
        h("span", { className: "text-string" }, '"Digital Admin"'),
        "],\n  ",
        h("span", { className: "text-tag" }, '"location"'),
        ": ",
        h("span", { className: "text-func" }, '"' + PROFILE.location + '"'),
        ",\n  ",
        h("span", { className: "text-tag" }, '"status"'),
        ": ",
        h("span", { className: "text-keyword" }, '"open_to_opportunities"'),
        "\n",
        h("span", { className: "text-ink-faint" }, "}")
      )
    )
  );
}

function Hero() {
  return h(
    "section",
    { id: "home", className: "relative pt-28 pb-20 px-4 sm:px-6 paper-grid" },
    h(
      "div",
      { className: "max-w-6xl mx-auto" },
      h(
        "div",
        { className: "grid grid-cols-1 lg:grid-cols-12 gap-8 items-start" },

        // Left column: JSON terminal card
        h(
          "div",
          { className: "lg:col-span-7 order-2 lg:order-1" },
          h(HeroJsonPanel),
          h(
            "p",
            { className: "mt-6 text-ink-soft text-sm sm:text-base leading-relaxed max-w-xl" },
            "Siswa Rekayasa Perangkat Lunak di " +
              PROFILE.school +
              " yang senang merapikan ide jadi produk digital nyata \u2014 mulai dari antarmuka web, presentasi, sampai urusan teknis di baliknya."
          ),
          h(
            "div",
            { className: "mt-6 flex flex-wrap gap-3" },
            h(
              "a",
              {
                href: PROFILE.whatsapp,
                target: "_blank",
                rel: "noreferrer",
                className:
                  "inline-flex items-center gap-2 px-5 py-2.5 rounded-md bg-ink text-paper font-mono text-xs font-medium hover:bg-keyword transition-colors",
              },
              h("i", { className: "fa-brands fa-whatsapp" }),
              " chat.whatsapp()"
            ),
            h(
              "a",
              {
                href: "#about",
                className:
                  "inline-flex items-center gap-2 px-5 py-2.5 rounded-md border border-line text-ink font-mono text-xs font-medium hover:border-ink transition-colors",
              },
              "scroll.down() \u2193"
            )
          )
        ),

        // Right column: photo + quick overview + socials
        h(
          "div",
          { className: "lg:col-span-5 order-1 lg:order-2 space-y-5" },
          h(
            "div",
            { className: "inline-flex items-center gap-2 px-3 py-1 rounded-full border border-line bg-surface font-mono text-[11px] text-ink-soft" },
            h("span", { className: "w-1.5 h-1.5 rounded-full bg-string animate-pulse" }),
            "status: available for school projects"
          ),
          h(
            "h1",
            { className: "font-display font-bold text-4xl sm:text-5xl leading-[1.05] text-ink" },
            "Rahmatullah ",
            h("span", { className: "text-keyword" }, "Sastra Ardiansyah")
          ),
          h(
            "div",
            { className: "rounded-lg border border-line bg-surface p-2 shadow-sm" },
            h(
              "div",
              { className: "flex items-center gap-2 px-2.5 py-2 font-mono text-[11px] text-ink-faint" },
              h("i", { className: "fa-regular fa-image" }),
              " home.jpeg"
            ),
            h("img", {
              src: "img/home.jpeg",
              alt: PROFILE.name,
              className: "w-full h-56 object-cover rounded-md bg-paper-dim",
              onError: (e) => {
                e.currentTarget.onerror = null;
                e.currentTarget.src = "https://via.placeholder.com/600x300/EFEDE6/1B1D1F?text=home.jpeg";
              },
            })
          ),
          h(
            "div",
            { className: "rounded-lg border border-line bg-surface p-5 animate-float-soft" },
            h(
              "div",
              { className: "flex items-center justify-between border-b border-line pb-3 mb-4" },
              h("span", { className: "font-mono text-xs text-ink-faint" }, "// quick_overview"),
              h("span", { className: "text-[10px] font-mono px-2 py-0.5 rounded bg-string-soft text-string" }, "active")
            ),
            h(
              "ul",
              { className: "space-y-3 text-sm text-ink-soft" },
              h(
                "li",
                { className: "flex gap-3" },
                h("i", { className: "fa-solid fa-graduation-cap mt-0.5 text-keyword shrink-0" }),
                h("span", null, PROFILE.school + " \u2014 " + PROFILE.major)
              ),
              h(
                "li",
                { className: "flex gap-3" },
                h("i", { className: "fa-solid fa-location-dot mt-0.5 text-keyword shrink-0" }),
                h("span", null, PROFILE.location)
              ),
              h(
                "li",
                { className: "flex gap-3" },
                h("i", { className: "fa-solid fa-gears mt-0.5 text-keyword shrink-0" }),
                h("span", null, "Web Development, Presentation Design, Digital Admin")
              )
            )
          ),
          h(
            "div",
            { className: "flex flex-wrap gap-2.5" },
            PROFILE.socials.map((s) =>
              h(
                "a",
                {
                  key: s.name,
                  href: s.href,
                  target: "_blank",
                  rel: "noreferrer",
                  "aria-label": s.name,
                  className:
                    "w-10 h-10 rounded-md border border-line bg-surface flex items-center justify-center text-ink-soft hover:text-ink hover:border-ink transition-colors",
                },
                h("i", { className: s.icon })
              )
            )
          )
        )
      )
    )
  );
}
