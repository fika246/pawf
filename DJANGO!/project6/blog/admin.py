from django.contrib import admin
from django.db import models
from django.forms import Textarea

from .models import Post


@admin.register(Post)
class PostAdmin(admin.ModelAdmin):

    list_display = (
        "title",
        "author",
        "short_body",
    )

    search_fields = (
        "title",
        "body",
        "author__username",
    )

    list_filter = (
        "author",
    )

    ordering = (
        "title",
    )

    list_per_page = 10

    formfield_overrides = {
        models.TextField: {
            "widget": Textarea(
                attrs={
                    "rows":18,
                    "placeholder":"Tulis isi artikel di sini...",
                    "style":"border-radius:14px;padding:18px;",
                }
            )
        }
    }

    def short_body(self, obj):
        return obj.body[:80] + "..." if len(obj.body) > 80 else obj.body

    short_body.short_description = "Content"