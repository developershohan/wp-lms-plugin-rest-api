// Make coursePlayer function globally available
function coursePlayer() {
  return {
    courseData: null,
    currentVideo: null,
    sidebarOpen: false,
    isDark: false,
    currentVideoIndex: 0,
    allVideos: [],
    
    init() {
      this.loadCourseData();
      this.initializeTheme();
      this.setupResizeHandler();
    },
    
    async loadCourseData() {
      try {
        const apiUrl = shLmsPlayer.apiUrl;
        const response = await fetch(apiUrl);
        this.courseData = await response.json();
        console.log(this.courseData);
        
        
        // Flatten all videos for navigation
        this.allVideos = [];
        this.courseData.course.chapters.forEach(chapter => {
          chapter.videos.forEach(video => {
            this.allVideos.push(video);
          });
        });
        
        // Initialize video states
        this.courseData.course.chapters.forEach(chapter => {
          chapter.isOpen = chapter.id === 1; // Open first chapter by default
          chapter.videos.forEach(video => {
            video.isBookmarked = false;
            video.isCompleted = false;
          });
        });
        
        const savedProgress = await this.loadProgress();
        if (savedProgress?.videoId) {
          const savedVideo = this.findVideoById(savedProgress.videoId);
          if (savedVideo) {
            this.selectVideo(savedVideo);
          }
        }

        // Select first video if no saved progress was applied
        if (!this.currentVideo && this.allVideos.length > 0) {
          this.selectVideo(this.allVideos[0]);
        }
        
        // Apply syntax highlighting after content is loaded
        this.$nextTick(() => {
          if (typeof hljs !== 'undefined') {
            hljs.highlightAll();
          }
        });
        
      } catch (error) {
        console.error('Failed to load course data:', error);
      }
    },
    
    selectVideo(video) {
      if (!video) return;
      if (video?.contentType) {
        video.contentType = video.contentType.toLowerCase();
        if (video.contentType === 'videos') {
          video.contentType = 'video';
        }
      }
      if (video?.videoUrl) {
        video.videoUrl = this.normalizeVideoUrl(video.videoUrl);
      }
      this.currentVideo = video;
      this.currentVideoIndex = this.allVideos.findIndex(v => v.id === video.id);
      
      // Open the chapter containing this video
      this.courseData.course.chapters.forEach(chapter => {
        chapter.isOpen = chapter.videos.some(v => v.id === video.id);
      });
      
      // Close sidebar on mobile
      if (this.isMobile()) {
        this.sidebarOpen = false;
      }
      
      // Apply syntax highlighting for new content
      this.$nextTick(() => {
        if (typeof hljs !== 'undefined') {
          hljs.highlightAll();
        }
      });

      this.saveProgress(video);
    },

    progressStorageKey() {
      return `sh-lms-progress-${shLmsPlayer.courseId}`;
    },

    getLocalProgress() {
      try {
        const raw = localStorage.getItem(this.progressStorageKey());
        return raw ? JSON.parse(raw) : null;
      } catch (error) {
        return null;
      }
    },

    saveLocalProgress(progress) {
      try {
        localStorage.setItem(this.progressStorageKey(), JSON.stringify(progress));
      } catch (error) {
        // Ignore localStorage errors (quota, private mode, etc).
      }
    },

    async loadProgress() {
      if (shLmsPlayer?.progressUrl && shLmsPlayer?.restNonce) {
        try {
          const response = await fetch(shLmsPlayer.progressUrl, {
            headers: {
              'X-WP-Nonce': shLmsPlayer.restNonce
            }
          });
          if (response.ok) {
            const progress = await response.json();
            if (progress?.videoId) {
              this.saveLocalProgress(progress);
              return progress;
            }
          }
        } catch (error) {
          // Fall back to local progress.
        }
      }

      return this.getLocalProgress();
    },

    saveProgress(video) {
      const progress = {
        videoId: video.id,
        updatedAt: Date.now()
      };

      this.saveLocalProgress(progress);

      if (shLmsPlayer?.progressUrl && shLmsPlayer?.restNonce) {
        fetch(shLmsPlayer.progressUrl, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-WP-Nonce': shLmsPlayer.restNonce
          },
          body: JSON.stringify(progress)
        }).catch(() => {
          // Ignore server errors; local storage already updated.
        });
      }
    },

    findVideoById(videoId) {
      return this.allVideos.find(video => video.id === videoId);
    },

    normalizeVideoUrl(url) {
      if (!url) return url;
      const trimmed = url.trim();
      const match = trimmed.match(/(?:youtu\.be\/|youtube\.com\/watch\?v=|youtube\.com\/embed\/)([^?&]+)/);
      if (match && match[1]) {
        return 'https://www.youtube.com/embed/' + match[1];
      }
      return trimmed;
    },

    toggleChapter(chapter) {
      // Close all chapters, then open selected one (accordion behavior)
      this.courseData.course.chapters.forEach(ch => {
        ch.isOpen = ch.id === chapter.id ? !ch.isOpen : false;
      });
    },
    
    toggleBookmark(video) {
      if (video) {
        video.isBookmarked = !video.isBookmarked;
      }
    },
    
    toggleComplete() {
      if (this.currentVideo) {
        this.currentVideo.isCompleted = !this.currentVideo.isCompleted;
      }
    },
    
    previousVideo() {
      if (this.hasPreviousVideo()) {
        this.currentVideoIndex--;
        this.selectVideo(this.allVideos[this.currentVideoIndex]);
      }
    },
    
    nextVideo() {
      if (this.hasNextVideo()) {
        this.currentVideoIndex++;
        this.selectVideo(this.allVideos[this.currentVideoIndex]);
      }
    },
    
    hasPreviousVideo() {
      return this.currentVideoIndex > 0;
    },
    
    hasNextVideo() {
      return this.currentVideoIndex < this.allVideos.length - 1;
    },
    
    get progressPercentage() {
      if (this.allVideos.length === 0) return 0;
      const completedVideos = this.allVideos.filter(v => v.isCompleted).length;
      return Math.round((completedVideos / this.allVideos.length) * 100);
    },
    
    toggleSidebar() {
      this.sidebarOpen = !this.sidebarOpen;
    },
    
    closeSidebar() {
      this.sidebarOpen = false;
    },
    
    isMobile() {
      return window.innerWidth <= 768;
    },
    
    initializeTheme() {
      const stored = localStorage.getItem('theme');
      const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
      this.isDark = stored ? stored === 'dark' : prefersDark;
      this.updateTheme();
    },
    
    toggleTheme() {
      this.isDark = !this.isDark;
      this.updateTheme();
    },
    
    updateTheme() {
      if (this.isDark) {
        document.documentElement.classList.add('dark');
      } else {
        document.documentElement.classList.remove('dark');
      }
      localStorage.setItem('theme', this.isDark ? 'dark' : 'light');
    },
    
    setupResizeHandler() {
      window.addEventListener('resize', () => {
        // Alpine.js will automatically re-evaluate isMobile() when needed
      });
    }
  }
}


