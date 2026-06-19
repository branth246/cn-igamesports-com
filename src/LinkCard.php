<?php

class LinkCard
{
    private string $url;
    private string $title;
    private string $description;
    private string $imageUrl;
    private array $tags;

    public function __construct(
        string $url = 'https://cn-igamesports.com',
        string $title = '爱游戏体育',
        string $description = '爱游戏体育 - 专业体育赛事资讯平台，提供最新体育动态与深度分析。',
        string $imageUrl = '',
        array $tags = ['体育', '赛事', '资讯']
    ) {
        $this->url = $url;
        $this->title = $title;
        $this->description = $description;
        $this->imageUrl = $imageUrl;
        $this->tags = $tags;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function setUrl(string $url): void
    {
        $this->url = $url;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getImageUrl(): string
    {
        return $this->imageUrl;
    }

    public function setImageUrl(string $imageUrl): void
    {
        $this->imageUrl = $imageUrl;
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function setTags(array $tags): void
    {
        $this->tags = $tags;
    }

    public function renderHtml(): string
    {
        $escapedUrl = htmlspecialchars($this->url, ENT_QUOTES, 'UTF-8');
        $escapedTitle = htmlspecialchars($this->title, ENT_QUOTES, 'UTF-8');
        $escapedDescription = htmlspecialchars($this->description, ENT_QUOTES, 'UTF-8');
        $escapedImageUrl = htmlspecialchars($this->imageUrl, ENT_QUOTES, 'UTF-8');

        $tagsHtml = '';
        foreach ($this->tags as $tag) {
            $escapedTag = htmlspecialchars($tag, ENT_QUOTES, 'UTF-8');
            $tagsHtml .= '<span class="link-card-tag">' . $escapedTag . '</span>';
        }

        $html = '<div class="link-card">';
        if (!empty($this->imageUrl)) {
            $html .= '<img class="link-card-image" src="' . $escapedImageUrl . '" alt="' . $escapedTitle . '">';
        }
        $html .= '<div class="link-card-content">';
        $html .= '<a class="link-card-title" href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer">' . $escapedTitle . '</a>';
        $html .= '<p class="link-card-description">' . $escapedDescription . '</p>';
        if (!empty($this->tags)) {
            $html .= '<div class="link-card-tags">' . $tagsHtml . '</div>';
        }
        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }

    public function renderWithFallback(): string
    {
        $escapedUrl = htmlspecialchars($this->url, ENT_QUOTES, 'UTF-8');
        $escapedTitle = htmlspecialchars($this->title, ENT_QUOTES, 'UTF-8');

        $html = '<div class="link-card-fallback">';
        $html .= '<a href="' . $escapedUrl . '" target="_blank" rel="noopener noreferrer">' . $escapedTitle . '</a>';
        $html .= '</div>';

        return $html;
    }

    public function __toString(): string
    {
        return $this->renderHtml();
    }
}

function renderLinkCard(string $url = 'https://cn-igamesports.com', string $title = '爱游戏体育', string $description = '爱游戏体育 - 专业体育赛事资讯平台', string $imageUrl = '', array $tags = ['体育']): string
{
    $card = new LinkCard($url, $title, $description, $imageUrl, $tags);
    return $card->renderHtml();
}

// 示例用法
$exampleCard1 = renderLinkCard();
echo $exampleCard1;

// 自定义卡片示例
$exampleCard2 = renderLinkCard(
    'https://cn-igamesports.com/news',
    '爱游戏体育新闻',
    '获取最新体育赛事新闻与深度报道。',
    '',
    ['体育', '新闻', '赛事']
);
echo $exampleCard2;