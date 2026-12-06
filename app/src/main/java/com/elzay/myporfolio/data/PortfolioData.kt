package com.elzay.myporfolio.data

import androidx.compose.runtime.mutableStateListOf

data class Project(
    val id: String,
    val title: String,
    val description: String,
    val techStack: List<String>,
    val imageUrl: String = "",
    val githubUrl: String = "",
    val liveUrl: String = "",
    val isFeatured: Boolean = false
)

data class Service(
    val id: String,
    val title: String,
    val description: String,
    val iconName: String,
    val priceRange: String
)

data class Inquiry(
    val id: String,
    val name: String,
    val email: String,
    val message: String,
    val timestamp: String = "Just now"
)

object PortfolioDataSource {
    val profile = ProfileInfo(
        name = "Janry Portfolio",
        title = "Full-Stack Web & Android Architect",
        bio = "Engineering high-performance web platforms, scalable APIs, and native Android applications. Turning visionary ideas into flawless digital products.",
        location = "Global / Remote",
        email = "janry@portfolio.dev",
        github = "https://github.com/",
        linkedin = "https://linkedin.com/",
        yearsOfExperience = "8+ Years",
        completedProjects = "120+"
    )

    val projects = mutableStateListOf(
        Project(
            id = "proj-1",
            title = "E-Commerce Enterprise SaaS",
            description = "High-throughput multi-vendor e-commerce platform built with Kotlin, Spring Boot, and Next.js featuring real-time inventory and Stripe billing.",
            techStack = listOf("Kotlin", "Spring Boot", "Next.js", "PostgreSQL"),
            githubUrl = "https://github.com",
            liveUrl = "https://github.com/zelahneaj-ai",
            isFeatured = true
        ),
        Project(
            id = "proj-2",
            title = "BossPay Mobile Wallet",
            description = "Secure peer-to-peer crypto & fiat payment mobile app built with Jetpack Compose, Coroutines, and secure biometric authentication.",
            techStack = listOf("Jetpack Compose", "Kotlin", "Coroutines", "Biometrics"),
            githubUrl = "https://github.com",
            liveUrl = "https://github.com/zelahneaj-ai",
            isFeatured = true
        ),
        Project(
            id = "proj-3",
            title = "AI Content Studio Pro",
            description = "AI-powered web application for automated copywriting, SEO optimization, and social media scheduling with OpenAI integration.",
            techStack = listOf("React", "Node.js", "OpenAI API", "TailwindCSS"),
            githubUrl = "https://github.com",
            liveUrl = "https://github.com/zelahneaj-ai",
            isFeatured = false
        ),
        Project(
            id = "proj-4",
            title = "CloudPulse DevOps Dashboard",
            description = "Real-time server monitoring and Kubernetes cluster health analyzer with alerting webhooks and Grafana metrics integration.",
            techStack = listOf("TypeScript", "Go", "Docker", "Kubernetes"),
            githubUrl = "https://github.com",
            liveUrl = "https://github.com/zelahneaj-ai",
            isFeatured = false
        )
    )

    val inquiries = mutableStateListOf(
        Inquiry("inq-1", "Alice Smith", "alice@startup.io", "Need a full-stack e-commerce web platform built ASAP.", "2 hours ago"),
        Inquiry("inq-2", "Mark Johnson", "mark@fintech.com", "Looking for native Android app development for our payment gateway.", "Yesterday")
    )

    val services = listOf(
        Service(
            id = "srv-1",
            title = "Full-Stack Web Development",
            description = "Custom responsive web apps, high-converting landing pages, and robust SaaS backends built for speed and scale.",
            iconName = "web",
            priceRange = "From $1,500"
        ),
        Service(
            id = "srv-2",
            title = "Native Android App Development",
            description = "Cutting-edge Android apps crafted with Jetpack Compose, Clean Architecture, and top-tier performance.",
            iconName = "phone",
            priceRange = "From $2,000"
        ),
        Service(
            id = "srv-3",
            title = "UI/UX Design & Branding",
            description = "Stunning, intuitive user interfaces and brand identities designed to captivate users and drive conversion.",
            iconName = "design",
            priceRange = "From $800"
        ),
        Service(
            id = "srv-4",
            title = "SEO & Performance Audit",
            description = "Comprehensive technical SEO optimization, Core Web Vitals acceleration, and security hardening.",
            iconName = "speed",
            priceRange = "From $500"
        )
    )
}

data class ProfileInfo(
    val name: String,
    val title: String,
    val bio: String,
    val location: String,
    val email: String,
    val github: String,
    val linkedin: String,
    val yearsOfExperience: String,
    val completedProjects: String
)
