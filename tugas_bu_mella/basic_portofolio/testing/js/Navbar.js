const NAV_TABS = [
  { id: "home", label: "home.tsx", dot: "bg-keyword" },
  { id: "about", label: "about.md", dot: "bg-string" },
  { id: "skills", label: "skills.json", dot: "bg-func" },
  { id: "education", label: "education.log", dot: "bg-keyword" },
  { id: "experience", label: "experience.sh", dot: "bg-tag" },
];

function NavTab({ tab, active, mobile, onClick }) {
  return h(
    "a",
    {
      href: "#" + tab.id,
      onClick: onClick,
      className: mobile
        ? "flex items-center gap-2 py-2.5 font-mono text-sm text-ink-soft border-b border-line last:border-b-0"
        : "flex items-center gap-2 px-4 border-r border-line font-mono text-xs transition-colors " +
          (active
            ? "bg-surface text-ink border-b-2 border-b-ink"
            : "text-ink-faint hover:text-ink hover:bg-surface/60"),
    },
    h("span", { className: "w-1.5 h-1.5 rounded-full " + tab.dot }),
    tab.label
  );
}

function Navbar() {
  const [open, setOpen] = useState(false);
  const [active, setActive] = useState("home");
  const [scrolled, setScrolled] = useState(false);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 12);
    onScroll();
    window.addEventListener("scroll", onScroll);

    const sections = NAV_TABS.map((t) => document.getElementById(t.id)).filter(Boolean);
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) setActive(entry.target.id);
        });
      },
      { rootMargin: "-40% 0px -50% 0px" }
    );
    sections.forEach((s) => observer.observe(s));

    return () => {
      window.removeEventListener("scroll", onScroll);
      observer.disconnect();
    };
  }, []);

  return h(
    "header",
    {
      className:
        "fixed top-0 inset-x-0 z-50 transition-shadow duration-300 " +
        (scrolled ? "shadow-[0_1px_0_0_#E1DFD5] bg-paper/90 backdrop-blur-md" : "bg-paper/70 backdrop-blur-sm"),
    },
    h(
      "div",
      { className: "max-w-6xl mx-auto px-4 sm:px-6" },
      h(
        "div",
        { className: "flex items-center justify-between h-14 border-b border-line" },
        h(
          "a",
          { href: "#home", className: "flex items-center gap-2 shrink-0" },
          h(
            "span",
            { className: "w-7 h-7 rounded-md bg-ink text-paper flex items-center justify-center font-mono text-xs font-semibold" },
            "RS"
          ),
          h(
            "div",
            { className: "hidden sm:flex flex-col leading-none" },
            h("span", { className: "font-display font-semibold text-sm text-ink" }, PROFILE.shortName),
            h("span", { className: "font-mono text-[10px] text-ink-faint" }, "~/portfolio")
          )
        ),
        h(
          "nav",
          { className: "hidden md:flex items-stretch h-14 -mb-px" },
          NAV_TABS.map((tab) => h(NavTab, { key: tab.id, tab: tab, active: active === tab.id }))
        ),
        h(
          "a",
          {
            href: "#contact",
            className:
              "hidden md:inline-flex items-center gap-2 px-4 py-1.5 rounded-md bg-ink text-paper font-mono text-xs font-medium hover:bg-keyword transition-colors",
          },
          "contact.run()"
        ),
        h(
          "button",
          {
            "aria-label": "Toggle navigation",
            onClick: () => setOpen((v) => !v),
            className: "md:hidden w-9 h-9 flex items-center justify-center rounded-md border border-line text-ink",
          },
          h("i", { className: "fa-solid " + (open ? "fa-xmark" : "fa-bars") })
        )
      )
    ),
    open &&
      h(
        "div",
        { className: "md:hidden border-b border-line bg-surface" },
        h(
          "nav",
          { className: "max-w-6xl mx-auto px-4 py-3 flex flex-col" },
          NAV_TABS.map((tab) =>
            h(NavTab, { key: tab.id, tab: tab, mobile: true, onClick: () => setOpen(false) })
          ),
          h(
            "a",
            {
              href: "#contact",
              onClick: () => setOpen(false),
              className: "mt-3 text-center px-4 py-2 rounded-md bg-ink text-paper font-mono text-xs font-medium",
            },
            "contact.run()"
          )
        )
      )
  );
}
