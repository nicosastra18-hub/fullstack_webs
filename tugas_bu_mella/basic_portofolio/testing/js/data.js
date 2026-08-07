// Shorthand for React.createElement, and the hooks we use across components.
// Declared once here so every other script (loaded after this one) can use them.
const h = React.createElement;
const { useState, useEffect } = React;

const PROFILE = {
  name: "Rahmatullah Sastra Ardiansyah",
  shortName: "Rahmatullah S.A.",
  school: "SMK Krian 1 Sidoarjo",
  major: "Teknik Rekayasa Perangkat Lunak",
  location: "Balongbendo, Sidoarjo, East Java",
  address: "Jl. Mayjen Bambang Yuwono No.21, Sirapan, Kemangsen, Balongbendo, Sidoarjo",
  email: "rahmatullahsastraardiansyah@gmail.com",
  phone: "+62 858-4743-9679",
  whatsapp: "https://wa.me/6285847439679",
  dob: "18 December 2008",
  gender: "Male",
  nationality: "Indonesia",
  bio: [
    "My name is Rahmatullah Sastra Ardiansyah. I am currently studying Software Engineering (Teknik Rekayasa Perangkat Lunak) at SMK Krian 1 Sidoarjo. I have a strong interest in technology, web design, PowerPoint presentations, and hardware analysis.",
    "I enjoy tackling new challenges, continuously practicing coding, and building practical digital products. My goal is to combine design aesthetics with clean engineering.",
  ],
  socials: [
    { name: "TikTok", href: "https://tiktok.com/@rsa.vix", icon: "fa-brands fa-tiktok" },
    { name: "Instagram", href: "https://www.instagram.com/rsa.vixx?igsh=MXg0NWEyMTAzNHRhag==", icon: "fa-brands fa-instagram" },
    { name: "YouTube", href: "https://youtube.com", icon: "fa-brands fa-youtube" },
    { name: "GitHub", href: "https://github.com/", icon: "fa-brands fa-github" },
    { name: "WhatsApp", href: "https://wa.me/6285847439679", icon: "fa-brands fa-whatsapp" },
  ],
  skills: [
    { name: "HTML5", icon: "fa-brands fa-html5", type: "tag" },
    { name: "CSS3", icon: "fa-brands fa-css3-alt", type: "string" },
    { name: "Bootstrap", icon: "fa-brands fa-bootstrap", type: "keyword" },
    { name: "React & Vite", icon: "fa-brands fa-react", type: "func" },
    { name: "Graphic Design", icon: "fa-solid fa-pen-nib", type: "string" },
    { name: "PowerPoint", icon: "fa-solid fa-file-powerpoint", type: "tag" },
  ],
  education: [
    { period: "2024 - 2027", current: true, school: "SMK Krian 1 Sidoarjo", detail: "Software Engineering (Teknik Rekayasa Perangkat Lunak)", icon: "fa-solid fa-graduation-cap" },
    { period: "2021 - 2024", current: false, school: "SMP Negeri 1 Krian", detail: "Junior High School Education", icon: "fa-solid fa-school" },
    { period: "2014 - 2021", current: false, school: "SDN Kemangsen 1", detail: "Elementary School Education", icon: "fa-solid fa-book-open" },
  ],
  experience: [
    {
      title: "Digital Product & Account Sales Administrator",
      subtitle: "Admin Penjualan Produk Digital & Akun",
      tag: "Practical Experience",
      desc: "Managed order processing, customer communication, and digital account distribution. Experienced in handling digital transaction verification and providing prompt technical support to customers.",
    },
  ],
  roles: ["Software Engineering Student", "Web Developer", "Presentation Designer", "Digital Admin"],
};
