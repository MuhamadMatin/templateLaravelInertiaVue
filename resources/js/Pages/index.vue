<script setup>
import { Head, Link } from "@inertiajs/vue3";
import { Icon } from "@iconify/vue";
import GuestLayout from "@/Layouts/guest.vue";

const features = [
  {
    title: "Conversation",
    description:
      "Engage in natural, intelligent conversations with AI for brainstorming, questions or casual chat",
    icon: "lucide:message-square",
    color: "text-blue-400",
    bg: "bg-blue-400/10",
  },
  {
    title: "Code Generator",
    description:
      "Generate clean, efficient and customizable code snippets for various use cases using AI",
    icon: "lucide:code-2",
    color: "text-emerald-400",
    bg: "bg-emerald-400/10",
  },
  {
    title: "Article Writer",
    description:
      "Craft well-structured and engaging articles on any subject using advanced AI writing assistance",
    icon: "lucide:pen-tool",
    color: "text-purple-400",
    bg: "bg-purple-400/10",
  },
  {
    title: "Blog Title Generator",
    description:
      "Discover compelling and attention-grabbing blog titles instantly with AI-powered suggestions",
    icon: "lucide:heading",
    color: "text-amber-400",
    bg: "bg-amber-400/10",
  },
  {
    title: "Background Removal",
    description:
      "Remove image backgrounds instantly and cleanly with our intelligent AI-based remover",
    icon: "lucide:image-minus",
    color: "text-rose-400",
    bg: "bg-rose-400/10",
  },
  {
    title: "Object Removal",
    description:
      "Easily erase unwanted elements from your photos using our precise AI object remover",
    icon: "lucide:eraser",
    color: "text-cyan-400",
    bg: "bg-cyan-400/10",
  },
];

const testimonials = [
  {
    name: "John Smith",
    role: "CTO, TechFlow",
    content:
      "The conversational AI feature is like having a brilliantly smart team member available 24/7. It helps me brainstorm architecture ideas flawlessly.",
  },
  {
    name: "Sarah Lee",
    role: "Senior Developer, DevSync",
    content:
      "Generating and reviewing code snippets has never been this fast. The code text feature literally cuts my programming and debugging time in half.",
  },
  {
    name: "Michael Chen",
    role: "Career Coach, NextStep",
    content:
      "The resume review tool provides actionable, deep feedback that helps my clients optimize their CVs and land interviews almost instantly.",
  },
  {
    name: "Emily Davis",
    role: "Content Strategist, WritePro",
    content:
      "I use the article writer daily. It understands tone and context perfectly, saving me hours of drafting and editing long-form content.",
  },
  {
    name: "David Kim",
    role: "Marketing Manager, GrowthHackers",
    content:
      "Struggling with click-worthy headlines is a thing of the past. The blog title writer is absolute magic and has boosted our click-through rates immensely.",
  },
  {
    name: "Anna Ivanova",
    role: "Freelance Designer, CreativeStudio",
    content:
      "I've tried many tools, but the background removal on this platform is pixel-perfect, incredibly fast, and handles complex edges like hair with ease.",
  },
];
</script>

<template>
  <GuestLayout>
    <Head title="NuxtSaAS Clone" />
  </GuestLayout>
</template>
